# As Aventuras do Tio Marcos e da Elusa - PHP + SQLite

Projeto profissional simples para hospedagem comum com PHP e SQLite.

## Requisitos
- PHP 8.0 ou superior
- Extensão PDO SQLite habilitada
- Permissão de escrita nas pastas `data/` e `uploads/`

## Instalação
1. Envie todos os arquivos para a hospedagem.
2. Garanta permissão de escrita para:
   - `data/`
   - `uploads/`
3. Acesse `index.php` no navegador.
4. Acesse o painel em `/admin`.

## Login inicial
- Usuário: `admin`
- Senha: `marcos123`

## O que o painel faz
- Criar, editar, publicar e excluir histórias
- Enviar capa para cada história
- Gerenciar personagens
- Enviar imagens para a galeria
- Alterar título, textos e cores do site

## Segurança importante
Antes de publicar oficialmente:
- Troque a senha em `includes/config.php`
- Use HTTPS na hospedagem
- Mantenha backup da pasta `data/` e `uploads/`

## Observação
O banco SQLite é criado automaticamente em `data/site.sqlite` no primeiro acesso.
