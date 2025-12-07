
<h2>Create Submission</h2>
<form id="submissionForm">
    <label>Amount: <input type="text" name="amount" required></label><br>
    <label>Buyer: <input type="text" name="buyer" required></label><br>
    <label>Receipt ID: <input type="text" name="receipt_id" required></label><br>
    <label>Items:
        <div id="itemsContainer">
            <input type="text" name="items[]" placeholder="Item 1" required>
        </div>
        <button type="button" id="addItem">Add Item</button>
    </label><br>
    <label>Buyer Email: <input type="email" name="buyer_email" required></label><br>
    <label>Note: <textarea name="note"></textarea></label><br>
    <label>City: <input type="text" name="city"></label><br>
    <label>Phone: <input type="text" name="phone"></label><br>
    <label>Entry By (ID): <input type="text" name="entry_by" required></label><br>
    <button type="submit">Submit</button>
</form>
<div id="submitMsg"></div>

<script>
/* Basic frontend validation and AJAX submit */
const addItemBtn = document.getElementById('addItem');
const itemsContainer = document.getElementById('itemsContainer');
addItemBtn.addEventListener('click', () => {
    const idx = itemsContainer.querySelectorAll('input').length + 1;
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'items[]';
    input.placeholder = 'Item ' + idx;
    itemsContainer.appendChild(input);
});

// Prepend 880 to phone
const phoneInput = document.querySelector('input[name="phone"]');
phoneInput.addEventListener('blur', () => {
    let v = phoneInput.value.trim();
    v = v.replace(/\D/g,'');
    if (v && !v.startsWith('880')) v = '880' + v;
    phoneInput.value = v;
});

document.getElementById('submissionForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const form = this;
    // Convert items[] to comma-separated string
    const items = Array.from(form.querySelectorAll('input[name="items[]"]'))
        .map(i => i.value.trim()).filter(Boolean).join(', ');
    const formData = new FormData();
    formData.append('amount', form.amount.value.trim());
    formData.append('buyer', form.buyer.value.trim());
    formData.append('receipt_id', form.receipt_id.value.trim());
    formData.append('items', items);
    formData.append('buyer_email', form.buyer_email.value.trim());
    formData.append('note', form.note.value.trim());
    formData.append('city', form.city.value.trim());
    formData.append('phone', form.phone.value.trim());
    formData.append('entry_by', form.entry_by.value.trim());

    // Frontend validations
    if (!/^\d+$/.test(formData.get('amount'))) { return showMsg('Amount must be numeric'); }
    if (!/^[A-Za-z0-9 ]{1,20}$/.test(formData.get('buyer'))) { return showMsg('Buyer invalid, max 20 chars'); }
    if (!formData.get('receipt_id')) { return showMsg('Receipt required'); }
    if (!formData.get('items')) { return showMsg('At least one item required'); }
    if (!/^\S+@\S+\.\S+$/.test(formData.get('buyer_email'))) { return showMsg('Invalid email'); }
    const note = formData.get('note');
    if (note) {
        const words = note.trim().split(/\s+/);
        if (words.length > 30) return showMsg('Note exceeds 30 words');
    }
    if (formData.get('city') && !/^[A-Za-z ]+$/.test(formData.get('city'))) { return showMsg('City invalid'); }
    if (!/^\d+$/.test(formData.get('phone'))) { return showMsg('Phone should be numbers'); }
    if (!/^\d+$/.test(formData.get('entry_by'))) { return showMsg('Entry_by should be numbers'); }

    // cookie check client-side
    const cookieName = '<?= addslashes($this->config['cookie_name'] ?? 'roxnor_submitted') ?>';
    if (document.cookie.split('; ').some(c => c.startsWith(cookieName + '='))) {
        return showMsg('You have already submitted in last 24 hours (cookie check)');
    }

    const res = await fetch('/submission/store', {
        method: 'POST',
        body: formData
    });
    const json = await res.json();
    showMsg(json.message);
    if (json.status === 'success') {
        // set cookie client side
        document.cookie = cookieName + "=1; path=/; max-age=" + 24*60*60;
        form.reset();
    }
});

function showMsg(m) { document.getElementById('submitMsg').textContent = m; }
</script>