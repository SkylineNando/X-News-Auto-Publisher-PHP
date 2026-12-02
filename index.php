<?php
declare(strict_types=1);
ini_set('display_errors','0');
if (!is_file(__DIR__.'/config.php')) { http_response_code(503); exit('Copie config.example.php para config.php e configure a API.'); }
$config=require __DIR__.'/config.php';
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS']==='off') { http_response_code(403); exit('Use HTTPS.'); }
session_set_cookie_params(['secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_start();
function e(string $s): string {return htmlspecialchars($s,ENT_QUOTES,'UTF-8');}
function request(string $url,array $headers,array|string $body): array {
 $c=curl_init($url); curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$body,CURLOPT_HTTPHEADER=>$headers,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>45]);
 $raw=curl_exec($c); $status=curl_getinfo($c,CURLINFO_HTTP_CODE); curl_close($c);
 if($raw===false) throw new RuntimeException('Falha de rede. Confira o X antes de repetir.');
 return [$status,json_decode($raw,true) ?? []];
}
function api(string $path,array|string $body,array $headers=[]): array {
 global $config;
 $lock=fopen(__DIR__.'/tokens.lock','c'); if(!$lock || !flock($lock,LOCK_EX)) throw new RuntimeException('Falha ao bloquear tokens.');
 try {
 $file=__DIR__.'/tokens.json'; $t=is_file($file)?json_decode(file_get_contents($file),true):$config;
 if(empty($t['access_token'])) throw new RuntimeException('Configure os tokens.');
 $send=fn($token)=>request('https://api.x.com/2/'.$path,array_merge(['Authorization: Bearer '.$token],$headers),$body);
 [$code,$data]=$send($t['access_token']);
 if($code===401){
 [$rc,$r]=request('https://api.x.com/2/oauth2/token',['Content-Type: application/x-www-form-urlencoded','Authorization: Basic '.base64_encode(urlencode($config['client_id']).':'.urlencode($config['client_secret']))],http_build_query(['grant_type'=>'refresh_token','refresh_token'=>$t['refresh_token']]));
 if($rc!==200 || empty($r['access_token'])) throw new RuntimeException('Falha ao renovar token: HTTP '.$rc.'. Autorize novamente o aplicativo.');
 $t=['access_token'=>$r['access_token'],'refresh_token'=>$r['refresh_token']??$t['refresh_token']];
 $tmp=__DIR__.'/tokens.tmp'; if(file_put_contents($tmp,json_encode($t))===false || !rename($tmp,$file)) throw new RuntimeException('Nao foi possivel salvar os tokens renovados.');
 chmod($file,0600); [$code,$data]=$send($t['access_token']);
 }
 if($code<200 || $code>=300) throw new RuntimeException('API X: HTTP '.$code.' - '.substr((string)($data['detail']??$data['title']??$data['error_description']??'Verifique permissoes e creditos.'),0,500));
 return $data;
 } finally {flock($lock,LOCK_UN);fclose($lock);}
}
if($_SERVER['REQUEST_METHOD']==='POST'){
 try {
 if(!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))) throw new RuntimeException('Formulario invalido.');
 unset($_SESSION['csrf']);
 $text=trim((string)($_POST['texto']??'')); $tags=trim((string)($_POST['tags']??'')); $link=trim((string)($_POST['link']??''));
 if($text==='') throw new RuntimeException('Informe o texto.');
 if($link!=='' && (!filter_var($link,FILTER_VALIDATE_URL)||parse_url($link,PHP_URL_SCHEME)!=='https')) throw new RuntimeException('Link invalido.');
 $body=['text'=>implode("\n\n",array_filter([$text,$tags,$link],fn($v)=>$v!==''))];
 $f=$_FILES['imagem']??null;
 if($f && $f['error']!==UPLOAD_ERR_NO_FILE){
 if($f['error']!==UPLOAD_ERR_OK || $f['size']>5242880 || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('Imagem invalida ou maior que 5 MB.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 if(!in_array($mime,['image/jpeg','image/png'],true)||!getimagesize($f['tmp_name'])) throw new RuntimeException('Use JPG ou PNG.');
 $r=api('media/upload',['media'=>new CURLFile($f['tmp_name'],$mime,$mime==='image/png'?'noticia.png':'noticia.jpg'),'media_category'=>'tweet_image','media_type'=>$mime]);
 $id=$r['data']['id']??null; if(!$id) throw new RuntimeException('Upload sem identificador.');
 $body['media']=['media_ids'=>[(string)$id]];
 }
 $r=api('tweets',json_encode($body,JSON_THROW_ON_ERROR),['Content-Type: application/json']);
 if(empty($r['data']['id'])) throw new RuntimeException('Resposta sem ID. Confira o X antes de repetir.');
 $_SESSION['result']='Publicado com sucesso!'; $_SESSION['url']='https://x.com/i/web/status/'.rawurlencode((string)$r['data']['id']);
 } catch(Throwable $ex){$_SESSION['result']=$ex instanceof RuntimeException?$ex->getMessage():'Falha interna. Verifique os logs.'; unset($_SESSION['url']);}
 header('Location: index.php',true,303);exit;
}
$_SESSION['csrf']=bin2hex(random_bytes(32));$result=$_SESSION['result']??'';$url=$_SESSION['url']??'';unset($_SESSION['result'],$_SESSION['url']);
?>
<!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>X News Auto Publisher | X</title><style>body{font:16px system-ui;background:#f4f6f4;color:#202520;margin:0;padding:24px}main{max-width:650px;margin:auto;background:white;padding:24px;border-radius:16px}label{display:block;margin:16px 0 6px;font-weight:600}input,textarea,button{box-sizing:border-box;width:100%;padding:12px;border:1px solid #ccc;border-radius:8px;font:inherit}button{background:#111;color:white;margin-top:20px;cursor:pointer}pre{white-space:pre-wrap;overflow-wrap:anywhere;font:inherit}img{max-width:100%;max-height:300px}small{color:#666}</style><main><h1>𝕏 X News Auto Publisher</h1><p>Publicar no X</p><?php if($result):?><p role="status"><?=e($result)?> <?php if($url):?><a href="<?=e($url)?>">Ver publicação</a><?php endif;?></p><?php endif;?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><label for="texto">Texto</label><textarea id="texto" name="texto" rows="5" required></textarea><label for="tags">Hashtags</label><textarea id="tags" name="tags">#Noticias #Atualidades</textarea><label for="link">Link</label><input id="link" name="link" type="url" value=""><label for="imagem">Imagem (JPG ou PNG, até 5 MB)</label><input id="imagem" name="imagem" type="file" accept="image/jpeg,image/png"><h3>Prévia</h3><pre id="preview"></pre><small id="count"></small><p><img id="photo" hidden alt="Prévia"></p><button>Publicar no X</button></form></main><script>const fields=['texto','tags','link'].map(x=>document.getElementById(x));function update(){let t=fields.map(x=>x.value.trim()).filter(Boolean).join('\n\n');document.getElementById('preview').textContent=t;document.getElementById('count').textContent=Array.from(t.replace(/https?:\/\/\S+/g,'x'.repeat(23))).length+' / 280 (estimativa)'}fields.forEach(x=>x.addEventListener('input',update));update();let u;document.getElementById('imagem').onchange=e=>{if(u)URL.revokeObjectURL(u);let f=e.target.files[0],p=document.getElementById('photo');p.hidden=!f;if(f)p.src=u=URL.createObjectURL(f)};document.querySelector('form').onsubmit=()=>{document.querySelector('button').disabled=true};</script></html>
