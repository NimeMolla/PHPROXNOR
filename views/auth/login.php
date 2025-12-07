
<h2>Login</h2>
<form id="loginForm">
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
</form>
<div id="loginMsg"></div>
<script>
document.getElementById('loginForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const f = new FormData(this);
    const res = await fetch('/login', { method: 'POST', body: f });
    const data = await res.json();
    document.getElementById('loginMsg').textContent = data.message;
    if (data.status === 'success') {
        setTimeout(()=> location = '/submission/create', 500);
    }
});
</script>