<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId=exigirLogin(); $dados=lerEntrada();
$id=filter_var($dados['partida_id']??null,FILTER_VALIDATE_INT);
if(!$id||$id<1) erro('Partida inválida.');
require_once __DIR__ . '/../db.php'; iniciarSessao();
$key='ao_vivo_'.$id; $saved=$_SESSION[$key]??null;
if(!$saved||empty($saved['partidas'])) erro('A sessão da partida expirou. Volte às partidas e inicie novamente.',409);
try{
    $pdo->beginTransaction();
    $q=$pdo->prepare("SELECT c.id FROM calendario c JOIN temporadas t ON t.id=c.temporada_id JOIN carreiras ca ON ca.id=t.carreira_id WHERE c.id=? AND ca.usuario_id=? FOR UPDATE");
    $q->execute([$id,$usuarioId]); if(!$q->fetch()) throw new RuntimeException('Partida não encontrada para esta carreira.');
    foreach($saved['partidas'] as $p){
        $gc=0;$gf=0;
        foreach($p['eventos'] as $ev) if($ev['tipo']==='GOL'){ if((int)$ev['clube_id']===(int)$p['clube_casa_id'])$gc++;else $gf++; }
        if($p['status']==='FINALIZADA') { $gc=(int)$p['gols_casa'];$gf=(int)$p['gols_fora']; }
        $u=$pdo->prepare("UPDATE calendario SET gols_casa=?,gols_fora=?,status='FINALIZADA' WHERE id=? AND temporada_id=?");
        $u->execute([$gc,$gf,(int)$p['id'],(int)$saved['temporada_id']]);
    }
    $pdo->commit();
    foreach($saved['partidas'] as &$p){$gc=0;$gf=0;foreach($p['eventos'] as $ev)if($ev['tipo']==='GOL'){if((int)$ev['clube_id']===(int)$p['clube_casa_id'])$gc++;else $gf++;}$p['gols_casa']=$p['status']==='FINALIZADA'?(int)$p['gols_casa']:$gc;$p['gols_fora']=$p['status']==='FINALIZADA'?(int)$p['gols_fora']:$gf;$p['status']='FINALIZADA';$p['tem_eventos']=false;}
    unset($p); $out=['sucesso'=>true,'minha_partida_id'=>(int)$id,'meu_clube_id'=>(int)$saved['meu_clube_id'],'rodada'=>(int)$saved['rodada'],'acrescimos'=>[2,3],'total_ticks'=>95,'tabela_base'=>$saved['tabela_base']??[],'partidas'=>$saved['partidas']];
    unset($_SESSION[$key]); responder($out);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('[AO_VIVO finalizar] '.$e->getMessage());erro('Não foi possível salvar o resultado. '.$e->getMessage(),500);}
