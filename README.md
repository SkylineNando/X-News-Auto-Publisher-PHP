# X News Auto Publisher — PHP

Integração em PHP puro com a API v2 do X para publicação de notícias, manchetes, hashtags, links e imagens. A versão inicial oferece publicação manual; coleta e publicação automática são objetivos futuros.

## Requisitos
PHP 8.2+, cURL, OpenSSL, Fileinfo, HTTPS e aplicativo X com acesso à API e créditos suficientes. Não requer Composer, MySQL ou SSH.

## Instalação
1. Copie `config.example.php` para `config.php` e preencha localmente as quatro credenciais OAuth 2.0.
2. Autorize os escopos `tweet.read`, `tweet.write`, `users.read`, `media.write` e `offline.access`.
3. Envie os arquivos ao servidor Apache e proteja o painel com a autenticação do site existente. Não há senha adicional nem restrição por IP.
4. Acesse `index.php` via HTTPS e teste primeiro texto, depois imagem.

## Funcionalidades
- Formulário responsivo com prévia e contador estimado.
- Texto, hashtags, link HTTPS e imagem JPG/PNG de até 5 MB.
- OAuth 2.0 com tentativa de renovação após HTTP 401.
- CSRF e validação de imagem.

## API e erros
- POST `/2/tweets`: publicação.
- POST `/2/media/upload`: mídia.
- POST `/2/oauth2/token`: renovação.
- HTTP 401: confira tokens; 402: confira créditos; 403: confira escopos e acesso ao endpoint; 429: aguarde o limite.

Documentação: https://docs.x.com/ — Console: https://console.x.com/

## Segurança
Nunca envie config.php, tokens ou logs ao GitHub. O .gitignore e .htaccess ajudam a proteger esses arquivos, mas não substituem autenticação do painel. Em produção, prefira armazenamento privado fora da raiz web. Revogue credenciais expostas. Respeite direitos autorais, fontes e políticas de automação do X.

## Roadmap
- [ ] Captura RSS e APIs de notícias.
- [ ] Deduplicação e fila de publicação.
- [ ] Agendamento CRON e publicação automática.
- [ ] OAuth PKCE e diagnóstico detalhado.
- [ ] Validação de publicação real em produção.

## Licença
A definir pelo responsável. Projeto independente, sem vínculo oficial com X Corp.
