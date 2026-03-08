Este PR implementa um plugin WordPress que adiciona um sistema de votação (Like/Dislike) em posts.

Funcionalidades:

- Interface automática de votação em posts
- Interação via AJAX sem recarregar a página
- Persistência dos votos utilizando post_meta
- Controle de voto por visitante usando localStorage
- Bloco Gutenberg que exibe ranking de posts por número de likes

Estrutura do plugin:

bx-like/
├ bx-like.php
├ block.js
└ assets/
  ├ js/vote.js
  └ css/style.css

Instruções de instalação:

1. Copiar pasta do plugin para /wp-content/plugins
2. Ativar o plugin no painel WordPress
3. Os botões de votação aparecem automaticamente nos posts
4. O bloco "Posts Ranking" pode ser usado no editor Gutenberg
