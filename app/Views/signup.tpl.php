
<div class="row d-flex justify-content-center g-3">
    <div class="col-md-9">
        <h1>Sign up</h1>
        <form action="/auth/signup" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input required type="text" name="username" class="form-control" id="username" placeholder="Enter your username">
            </div>
            <div class="mb-3">
                <label for="fiscalcode" class="form-label">Fiscal Code</label>
                <input required type="text" name="fiscalcode" class="form-control" id="fiscalcode" placeholder="Enter your fiscal code">
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input required type="number" name="age" class="form-control" id="age" placeholder="Enter your age">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input required type="email" name="email" class="form-control" id="email" placeholder="name@example.com">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" required name="password" class="form-control" id="password">
            </div>
            <div>
                <label for="roletype" class="form-label">Role Type</label>
                <select required name="roletype" class="form-control" id="roletype">
                    <option value="">Select a role</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                </select>
            </div>
            
            <div class="mb-3 text-center mt-3">
                <button class="btn btn-success">SIGN UP</button>
            </div>
        </form>
    </div>
</div>
