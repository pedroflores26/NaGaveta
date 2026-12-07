#!/usr/bin/env python3
# Bot de validação em tempo real para projetos PHP, SQL, CSS e arquivos web.
# Analisa SOMENTE arquivos criados depois que o bot é iniciado.
# Arquivos antigos e arquivos apenas modificados são ignorados.

import argparse
import os
import re
import shutil
import subprocess
import sys
import time
from pathlib import Path
from html.parser import HTMLParser

try:
    from watchdog.events import FileSystemEventHandler
    from watchdog.observers import Observer
except ImportError:
    print("Dependência ausente. Instale com: pip install watchdog")
    raise SystemExit(1)

# Cores ANSI (funcionam no Windows Terminal e PowerShell modernos)
RESET = "\033[0m"
RED = "\033[91m"
GREEN = "\033[92m"
YELLOW = "\033[93m"
CYAN = "\033[96m"
BOLD = "\033[1m"

IGNORAR_PASTAS = {
    ".git", ".idea", ".vscode", "__pycache__", "vendor",
    "node_modules", ".venv", "venv"
}
IGNORAR_ARQUIVOS = {".DS_Store", "Thumbs.db"}
EXTENSOES_TEXTO = {
    ".php", ".phtml", ".php5", ".sql", ".css", ".html", ".htm",
    ".js", ".json", ".xml", ".txt", ".md"
}
EXTENSOES_IMAGEM = {
    ".png", ".jpg", ".jpeg", ".gif", ".webp", ".bmp", ".ico"
}

def mensagem(cor, rotulo, texto):
    print(f"{cor}{BOLD}[{rotulo}]{RESET} {texto}", flush=True)

def caminho_ignorado(path: Path, raiz: Path) -> bool:
    try:
        partes = path.relative_to(raiz).parts
    except ValueError:
        return True
    return any(p in IGNORAR_PASTAS for p in partes) or path.name in IGNORAR_ARQUIVOS

def ler_texto(path: Path):
    dados = path.read_bytes()
    if not dados:
        return None, "arquivo vazio"
    if dados.startswith(b"\xef\xbb\xbf"):
        return None, "arquivo contém BOM UTF-8 no início"
    try:
        return dados.decode("utf-8"), None
    except UnicodeDecodeError:
        return None, "não está codificado em UTF-8"

def balanceamento(texto, abre="{[(", fecha="}])"):
    pilha = []
    aspas = None
    escape = False
    comentario_linha = False
    comentario_bloco = False
    linha = 1
    pares = dict(zip(fecha, abre))

    i = 0
    while i < len(texto):
        c = texto[i]
        prox = texto[i + 1] if i + 1 < len(texto) else ""

        if c == "\n":
            linha += 1
            comentario_linha = False
            i += 1
            continue
        if comentario_linha:
            i += 1
            continue
        if comentario_bloco:
            if c == "*" and prox == "/":
                comentario_bloco = False
                i += 2
            else:
                i += 1
            continue
        if aspas:
            if escape:
                escape = False
            elif c == "\\":
                escape = True
            elif c == aspas:
                aspas = None
            i += 1
            continue

        if c == "/" and prox == "/":
            comentario_linha = True
            i += 2
            continue
        if c == "/" and prox == "*":
            comentario_bloco = True
            i += 2
            continue
        if c == "#":
            comentario_linha = True
            i += 1
            continue
        if c in ("'", '"', "`"):
            aspas = c
        elif c in abre:
            pilha.append((c, linha))
        elif c in fecha:
            if not pilha or pilha[-1][0] != pares[c]:
                return f"delimitador '{c}' inesperado na linha {linha}"
            pilha.pop()
        i += 1

    if comentario_bloco:
        return "comentário /* iniciado e não fechado"
    if aspas:
        return f"string iniciada com {aspas} não foi fechada"
    if pilha:
        c, ln = pilha[-1]
        return f"'{c}' aberto na linha {ln} não foi fechado"
    return None

class ChecadorHTML(HTMLParser):
    VOID = {"area", "base", "br", "col", "embed", "hr", "img", "input",
            "link", "meta", "param", "source", "track", "wbr"}
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.pilha = []
        self.erros = []
    def handle_starttag(self, tag, attrs):
        if tag not in self.VOID:
            self.pilha.append((tag, self.getpos()[0]))
    def handle_startendtag(self, tag, attrs):
        pass
    def handle_endtag(self, tag):
        if tag in self.VOID:
            return
        if not self.pilha:
            self.erros.append(f"tag </{tag}> sem abertura na linha {self.getpos()[0]}")
        elif self.pilha[-1][0] == tag:
            self.pilha.pop()
        else:
            self.erros.append(
                f"tag </{tag}> fora de ordem na linha {self.getpos()[0]} "
                f"(esperava </{self.pilha[-1][0]}>)"
            )
            # Não tenta adivinhar/reparar a estrutura após divergência.

def validar_php(path, texto):
    erros = []
    php = shutil.which("php")
    if php:
        proc = subprocess.run(
            [php, "-l", str(path)],
            capture_output=True, text=True, encoding="utf-8", errors="replace",
            timeout=20
        )
        if proc.returncode != 0:
            saida = (proc.stdout + "\n" + proc.stderr).strip()
            erros.append(saida or "PHP encontrou erro de sintaxe")
    else:
        erro = balanceamento(texto)
        if erro:
            erros.append(erro)
    if "mysql_" in texto:
        return erros, ["uso de funções mysql_* antigas; prefira PDO ou MySQLi"]
    return erros, []

def validar_css(texto):
    erros = []
    erro = balanceamento(texto, "{(", "})")
    if erro:
        erros.append(erro)
    for n, linha in enumerate(texto.splitlines(), 1):
        s = linha.strip()
        if not s or s.startswith(("/*", "*", "//", "@")) or s in ("}", "{"):
            continue
        if "{" not in s and "}" not in s and ":" not in s and not s.startswith("/*"):
            # Linhas de seletores podem ser válidas; não as classifica como erro.
            continue
        if ":" not in s and ";" in s and "{" not in s:
            erros.append(f"possível declaração sem ':' na linha {n}")
    return erros

def validar_sql(texto):
    erros = []
    erro = balanceamento(texto, "(", ")",)
    if erro:
        erros.append(erro)
    # Verificação simples de aspas e estrutura. Não substitui o parser do MySQL.
    sem_comentarios = re.sub(r"/\\*.*?\\*/", "", texto, flags=re.S)
    comandos = [x.strip() for x in sem_comentarios.split(";") if x.strip()]
    if texto.strip() and comandos:
        ultimo = comandos[-1].strip()
        if not ultimo.startswith("--") and not ultimo.endswith("*/"):
            # Dump do phpMyAdmin pode terminar em comandos sem ponto e vírgula
            # ou delimitadores especiais; apenas alerta, não reprova.
            if not re.search(r"(?:\\*/\\s*)$", texto.strip()):
                pass
    return erros

def validar_imagem(path):
    dados = path.read_bytes()
    ext = path.suffix.lower()
    if not dados:
        return ["arquivo de imagem vazio"]
    assinaturas = {
        ".png": lambda b: b.startswith(b"\x89PNG\r\n\x1a\n"),
        ".jpg": lambda b: b.startswith(b"\xff\xd8\xff"),
        ".jpeg": lambda b: b.startswith(b"\xff\xd8\xff"),
        ".gif": lambda b: b.startswith((b"GIF87a", b"GIF89a")),
        ".webp": lambda b: len(b) >= 12 and b[:4] == b"RIFF" and b[8:12] == b"WEBP",
        ".bmp": lambda b: b.startswith(b"BM"),
        ".ico": lambda b: b.startswith(b"\x00\x00\x01\x00"),
    }
    if ext in assinaturas and not assinaturas[ext](dados):
        return [f"conteúdo não parece ser uma imagem {ext} válida (assinatura incorreta)"]
    avisos = []
    if len(dados) > 5 * 1024 * 1024:
        avisos.append("imagem maior que 5 MB")
    return [], avisos

def validar(path: Path):
    ext = path.suffix.lower()
    try:
        if ext in EXTENSOES_IMAGEM:
            erros, avisos = validar_imagem(path)
            return erros, avisos

        if ext == ".svg":
            texto, erro = ler_texto(path)
            if erro:
                return [erro], []
            if "<svg" not in texto.lower():
                return ["não foi encontrada a tag <svg>"], []
            return [], []

        if ext not in EXTENSOES_TEXTO:
            return [], [f"tipo de arquivo {ext or '(sem extensão)'} não possui validador configurado"]

        texto, erro = ler_texto(path)
        if erro:
            return [erro], []

        if ext in (".php", ".phtml", ".php5"):
            return validar_php(path, texto)
        if ext == ".css":
            return validar_css(texto), []
        if ext == ".sql":
            return validar_sql(texto), []
        if ext in (".html", ".htm"):
            parser = ChecadorHTML()
            try:
                parser.feed(texto)
                parser.close()
            except Exception as e:
                parser.erros.append(str(e))
            for tag, ln in parser.pilha:
                parser.erros.append(f"tag <{tag}> aberta na linha {ln} sem fechamento")
            return parser.erros, []
        if ext == ".json":
            import json
            try:
                json.loads(texto)
                return [], []
            except json.JSONDecodeError as e:
                return [f"JSON inválido na linha {e.lineno}, coluna {e.colno}: {e.msg}"], []
        if ext == ".xml":
            import xml.etree.ElementTree as ET
            try:
                ET.fromstring(texto)
                return [], []
            except ET.ParseError as e:
                return [f"XML inválido: {e}"], []
        if ext == ".js":
            node = shutil.which("node")
            if node:
                proc = subprocess.run([node, "--check", str(path)], capture_output=True,
                                      text=True, timeout=20)
                return ([] if proc.returncode == 0 else [(proc.stderr or proc.stdout).strip()]), []
            return [], ["Node.js não instalado; sintaxe JavaScript não foi verificada"]
        if ext in (".txt", ".md"):
            return [], []
        return [], []
    except subprocess.TimeoutExpired:
        return ["validação excedeu o tempo limite"], []
    except Exception as e:
        return [f"não foi possível validar: {e}"], []

def esperar_arquivo_pronto(path: Path, tentativas=12, intervalo=0.5):
    anterior = None
    iguais = 0
    for _ in range(tentativas):
        try:
            atual = (path.stat().st_size, path.stat().st_mtime_ns)
        except (FileNotFoundError, PermissionError):
            time.sleep(intervalo)
            continue
        if atual == anterior:
            iguais += 1
            if iguais >= 2:
                return True
        else:
            iguais = 0
            anterior = atual
        time.sleep(intervalo)
    return False

class NovoArquivoHandler(FileSystemEventHandler):
    def __init__(self, raiz):
        self.raiz = raiz.resolve()
        self.processados = set()

    def on_created(self, event):
        if event.is_directory:
            return
        self.processar(Path(event.src_path))

    def on_moved(self, event):
        if event.is_directory:
            return
        self.processar(Path(event.dest_path))

    def processar(self, path):
        try:
            path = path.resolve()
            if caminho_ignorado(path, self.raiz) or path in self.processados:
                return
            if not path.is_file():
                return
            self.processados.add(path)
            if not esperar_arquivo_pronto(path):
                mensagem(YELLOW, "AVISO", f"{path.name}: arquivo ainda está sendo copiado ou está inacessível; ignorado.")
                return
            erros, avisos = validar(path)
            relativo = path.relative_to(self.raiz)
            if erros:
                mensagem(RED, "ERRO", str(relativo))
                for erro in erros:
                    print(f"  {RED}✗ {erro}{RESET}", flush=True)
            elif avisos:
                mensagem(YELLOW, "AVISO", str(relativo))
                for aviso in avisos:
                    print(f"  {YELLOW}! {aviso}{RESET}", flush=True)
            else:
                mensagem(GREEN, "OK", f"{relativo}: arquivo aprovado.")
        except (FileNotFoundError, PermissionError):
            return
        except Exception as e:
            mensagem(RED, "FALHA", f"{path.name}: {e}")

def main():
    parser = argparse.ArgumentParser(
        description="Monitora somente arquivos NOVOS adicionados à pasta do projeto."
    )
    parser.add_argument("pasta", nargs="?", default="NaGaveta",
                        help="pasta do projeto (padrão: NaGaveta)")
    args = parser.parse_args()
    raiz = Path(args.pasta).expanduser().resolve()
    if not raiz.is_dir():
        print(f"Pasta não encontrada: {raiz}")
        print("Exemplo: python bot_validador.py C:\\Projetos\\NaGaveta")
        raise SystemExit(1)

    print(f"{BOLD}{CYAN}BOT VALIDADOR — MONITORAMENTO EM TEMPO REAL{RESET}")
    print(f"Pasta monitorada: {raiz}")
    print(f"{YELLOW}Arquivos que já existem serão ignorados. Alterações em arquivos antigos também.{RESET}")
    print("Para encerrar, pressione Ctrl+C.\n")

    handler = NovoArquivoHandler(raiz)
    observer = Observer()
    observer.schedule(handler, str(raiz), recursive=True)
    observer.start()
    try:
        while True:
            time.sleep(1)
    except KeyboardInterrupt:
        print("\nEncerrando monitoramento...")
        observer.stop()
    observer.join()

if __name__ == "__main__":
    main()
