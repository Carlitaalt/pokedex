<?php

$pageTitle = 'Catalogue';

require __DIR__ . '/partials/header.php';
require __DIR__ . '/src/db.php';
require __DIR__ . '/src/pokemon.php';

$pokemons = findAllPokemons(getDb());

?>
<p class="status">
  <?= count($pokemons) ?>
  Pokémon
</p>
<ul class="grid">
  <?php
    foreach($pokemons as $pokemon): ?>
  <li>
    <div class="card">
    <span class="card-number">#<?= str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) ?></span>
      <img class="card-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $pokemon['id'] ?>.png" alt="" width="72" height="72">
      <span class="card-name"><?= $pokemon['name'] ?></span>
    </div>
  </li>
  <?php endforeach;
  ?>
</ul>

<?php
require __DIR__ . '/partials/footer.php';
?>