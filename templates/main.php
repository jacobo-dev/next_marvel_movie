<main>
    <section>
        <img src="<?= $poster_url; ?>" width="300" alt="Poster from <?= $title; ?>" 
        style="border-radius: 16px"/>
    </section>

    <hgroup>
        <h3><?= $title; ?> <?= $untilMessage; ?> </h3>
        <p>Release date: <?= $release_date; ?></p>
        <p>The next one is: <?= $following_production; ?></p>
    </hgroup>

</main>