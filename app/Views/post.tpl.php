<?php /** @var object $post */ ?>

<div class="row"> 
    <div class="col-md-9"> 
        <article>
            <h1><?= htmlentities($post->title) ?></h1>
            <p>
                <time><?= htmlentities($post->datecreated) ?></time>
                by <a href="mailto:<?= htmlentities($post->email) ?>"><?= htmlentities($post->email) ?></a>
            </p>
            <p><?= htmlentities($post->message) ?></p>
        </article>

        <div class="row">
            <?php if (canEditPost($post->user_id)) { ?>
            <div class="col-md-6">
                <form action="/posts/<?= $post->id ?>/edit" method="GET">
                    <button class="btn btn-primary">Edit</button>
                </form>
            </div>
            <?php } ?>
            <?php if (canDeletePost($post->user_id)) { ?>
            <div class="col-md-6">
                <form action="/posts/<?= $post->id ?>/delete" method="POST">
                    <button class="btn btn-danger">Delete</button>
                </form>
            </div>
            <?php } ?>
        </div>

        <hr class="my-4">

        <?php if (isUserLoggedIn()) { ?>
        <div class="row mt-4">
            <div class="col-md-12">
                <h2>Leave a comment</h2>
                <form action="/posts/<?= $post->id ?>/comments" method="POST">
                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
        
        <?php } else { ?>
            <p>You must be logged in to leave a comment</p>
        <?php } ?>

        <hr class="my-4">
        
        <div class="row mt-4">
            <div class="col-md-12">
                <h2>Comments</h2>
                <?php
                if (empty($comments)) {
                    echo "<p>No comments yet :(</p>";
                }
                foreach ($comments as $comment) {
                    ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <p class="card-text"><?= htmlentities($comment->comment) ?></p>
                            <p class="card-text">
                                <small class="text-muted">
                                    <?= htmlentities($comment->datecreated) ?> by <a href="mailto:<?= htmlentities($comment->email) ?>"><?= htmlentities($comment->email) ?></a>
                                </small>
                            </p>
                        </div>
                        <?php if (canDeleteComment($comment->user_id)) { ?>
                        <div class="card-footer">
                            <form action="/comments/<?= $comment->id ?>/delete" method="POST">
                                <input type="hidden" name="post_id" value="<?= $post->id ?>">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                        <?php } ?>
                    </div>
                    <?php
                }
                ?>
            </div>

        </div>
    </div>
</div>
