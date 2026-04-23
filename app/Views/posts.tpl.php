
<h1>Posts</h1>
    <?php
    foreach ($posts as $post) {
        ?>
        <article>
            <h1><a href="/posts/<?= $post->id ?>"><?= htmlentities($post->title) ?></a></h1>
            <p>
                <time><?= htmlentities($post->datecreated) ?></time>
                by <a href="mailto:<?= htmlentities($post->email) ?>"><?= htmlentities($post->email) ?></a>
            </p>
            <p><?= htmlentities($post->message) ?></p>
        </article>
        <?php
    }
    ?>
