
<h2>Signup</h2>
<form id="signupForm">
    <label>Name: <input type="text" name="name" required></label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Sign up</button>
</form>
<div id="signupMsg"></div>
<script>
document.getElementById('signupForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const f = new FormData(this);
    const res = await fetch('/signup', { method: 'POST', body: f });
    const data = await res.json();
    document.getElementById('signupMsg').textContent = data.message;
    if (data.status === 'success') {
        setTimeout(()=> location = '/login', 1000);
    }
});
</script>