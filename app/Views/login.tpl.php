
<div class="row d-flex justify-content-center g-3">
    <div class="col-md-9">
        <h1>Login</h1>
        <form action="/auth/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $token ?>">

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input required type="email" name="email" class="form-control" id="email" placeholder="name@example.com">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" required name="password" class="form-control" id="password">
            </div>
            
            <div class="mb-3 text-center">
                <button class="btn btn-success">LOGIN</button>
            </div>
        </form>
    </div>
</div>
