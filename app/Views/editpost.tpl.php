<div class="row d-flex justify-content-center g-3">
    <div class="col-md-9">
        <h1>EDIT POST </h1>
        <form action="/posts/<?= $post->id ?>" method="POST">

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input required type="email" value="<?= htmlentities($post->email) ?>" name="email" class="form-control" id="email" placeholder="name@example.com">
            </div>
             <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" required  name="title" class="form-control" id="title" value="<?= htmlentities($post->title) ?>">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Messsage</label>
                <textarea required name="message" class="form-control" id="message" rows="3"><?= htmlentities($post->message) ?></textarea>
            </div>
            <div class="mb-3 text-center">
                <button class="btn btn-success">SAVE</button>
            </div>
        </form>
    </div>
</div>
