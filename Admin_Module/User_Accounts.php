<html lang="en">
    
<?php
session_start();
include 'db_connection.php';
?>

<head>
    <meta charset="UTF-8">
    <title>User Accounts</title>
</head>

    <body>


        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div style="max-width:600px;margin:12px auto;padding:10px;background:#d4edda;border:1px solid #c3e6cb;color:#155724;border-radius:6px;">
                <?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div style="max-width:600px;margin:12px auto;padding:10px;background:#f8d7da;border:1px solid #f5c6cb;color:#721c24;border-radius:6px;">
                <?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>






        <h1>User Accounts</h1>
        <!-- Forms Row: Create (left) and Update (right) -->
        <div style="display:flex; gap:20px; align-items:flex-start; justify-content:center; max-width:1100px; margin:24px auto; flex-wrap:wrap;">
        <!-- DITO MAG START UNG FORM NG CREATE ACCOUNT  -->
        <form id="createForm" method="POST" action="createAcc.php" autocomplete="off" 
        style="flex:1; min-width:300px; max-width:520px; margin:0; padding:24px; border:1px solid #ccc; border-radius:10px; background:#f9f9f9;">
      <h2 style="text-align:center;">Create New Employee Account</h2>
        
      <div style="margin-bottom:16px;">
        <label for="Account_Owner" style="display:block; margin-bottom:6px;">Account Owner:</label>
        <input type="text" id="Account_Owner" name="Account_Owner" required 
               style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
    </div>

      <div style="margin-bottom:10px;">
        <label style="display:flex; align-items:center; gap:8px;">
          <input type="checkbox" id="autoGenToggle" />
          <span>Auto-generate Username and Password</span>
        </label>
        <small style="color:#555;">When enabled, Username and Password will be generated from Account Owner and the new Employee ID.</small>
      </div>
      <div style="margin-bottom:16px;">
          <label for="Username" style="display:block; margin-bottom:6px;">Username:</label>
          <input type="text" id="Username" name="Username"
                 style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
      </div>
  
      <div style="margin-bottom:16px;">
          <label for="Password" style="display:block; margin-bottom:6px;">Password:</label>
          <input type="password" id="Password" name="Password"
                 style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
      </div>
  
      <div style="margin-bottom:16px;">
          <label for="Department" style="display:block; margin-bottom:6px;">Department:</label>
          <select id="Department" name="Department" required 
                  style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
              <option value="Blocked">Options</option>
              <option value="Administrator">Admin</option>
              <option value="Human Resources">HR</option>
              <option value="Core">Core</option>
              <option value="Finance">Finance</option>
              <option value="Logistics">Logistics</option>
          </select>
      </div>
  
      <div style="margin-bottom:16px;">
          <label for="Position" style="display:block; margin-bottom:6px;">Position:</label>
          <select id="Position" name="Position" required 
                  style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
            <option value="Blocked">Options</option>
              <option value="Head">Head</option>
              <option value="Senior">Senior</option>
              <option value="Staff">Staff</option>
              <option value="Junior">Junior</option>
          </select>
      </div>
  
      <button type="submit" 
              style="width:100%; padding:10px; cursor: pointer; background:#2c3e50; color:#fff; border:none; border-radius:6px; font-size:16px;">
          Create Account
      </button>
  </form>

  <!-- DITO MAG START UNG FORM NG UPDATE ACCOUNT -->
  <form id="updateForm" method="POST" action="updateAcc.php" autocomplete="off" 
        style="flex:1; min-width:300px; max-width:520px; margin:0; padding:24px; border:1px solid #ccc; border-radius:10px; background:#f9f9f9;">
      <h2 style="text-align:center;">Update Employee Account</h2>

      <div style="margin-bottom:16px;">
        <label for="Employee_ID" style="display:block; margin-bottom:6px;">Employee ID:</label>
        <input type="number" id="Employee_ID" name="Employee_ID" min="0"
               style="padding:8px; border-radius:5px; border:1px solid #bbb; width:120px;">
               <button type="button" id="fetchBtn"
          style="margin-left:10px; padding:8px; background:#3498db;cursor:pointer; color:#fff; border:none; border-radius:5px;">
    Fetch
  </button>
      </div>

      
        
      <div style="margin-bottom:16px;">
        <label for="Account_Owner" style="display:block; margin-bottom:6px;">Account Owner:</label>
        <input type="text" id="Account_Owner" name="Account_Owner"
               style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
    </div>

      <div style="margin-bottom:16px;">
          <label for="Username" style="display:block; margin-bottom:6px;">Username:</label>
          <input type="text" id="Username" name="Username" 
                 style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
      </div>
  
      <div style="margin-bottom:16px;">
          <label for="Password" style="display:block; margin-bottom:6px;">Password:</label>
          <input type="password" id="Password" name="Password"
                 style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
      </div>
  
      <div style="margin-bottom:16px;">
          <label for="Department" style="display:block; margin-bottom:6px;">Department:</label>
          <select id="Department" name="Department" 
                  style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">
              <option value="Blocked">Options</option>
              <option value="Administrator">Admin</option>
              <option value="Human Resources">HR</option>
              <option value="Core">Core</option>
              <option value="Finance">Finance</option>
              <option value="Logistics">Logistics</option>
          </select>
      </div>
  
      <div style="margin-bottom:16px;">
          <label for="Position" style="display:block; margin-bottom:6px;">Position:</label>
          <select id="Position" name="Position"
                  style="width:100%; padding:8px; border-radius:5px; border:1px solid #bbb;">

                  <option value="Blocked">Options</option>
              <option value="Head">Head</option>
              <option value="Senior">Senior</option>
              <option value="Staff">Staff</option>
              <option value="Junior">Junior</option>
          </select>
          <div style="margin-top:8px; display:flex; gap:8px;">
            <button type="button" id="promoteBtn" 
                    style="padding:8px 12px; background:#28a745; color:#fff; border:none; border-radius:5px; cursor:pointer;">Promote Employee</button>
            <button type="button" id="demoteBtn" 
                    style="padding:8px 12px; background:#dc3545; color:#fff; border:none; border-radius:5px; cursor:pointer;">Demote Employee</button>
          </div>
      </div>
  
      <button type="submit" 
              style="width:100%; padding:10px; background:#2c3e50; color:#fff; border:none; border-radius:6px; font-size:16px;">
          Update Employee Account
      </button>
  </form>
  </div>

<div style="text-align: center;">
    <button onclick="window.location.href='acc_Table.php'" 
            style="padding:10px; cursor:pointer; background:#2c3e50; color:#fff; border:none; border-radius:6px; font-size:16px; margin-top:10px;">
        View All Accounts
    </button>
</div>



<!--Fetch Employee account-->
<script>
  // Create form auto-generate toggle
  const createForm = document.getElementById('createForm');
  const autoGen = createForm.querySelector('#autoGenToggle');
  const cOwner = createForm.querySelector('#Account_Owner');
  const cUser  = createForm.querySelector('#Username');
  const cPass  = createForm.querySelector('#Password');

  function applyAutoGenState() {
    const enabled = autoGen.checked;
    if (enabled) {
      cUser.value = '';
      cPass.value = '';
      cUser.placeholder = 'Will be auto-generated';
      cPass.placeholder = 'Will be auto-generated';
      cUser.readOnly = true;
      cPass.readOnly = true;
    } else {
      cUser.placeholder = '';
      cPass.placeholder = '';
      cUser.readOnly = false;
      cPass.readOnly = false;
    }
  }
  autoGen.addEventListener('change', applyAutoGenState);
  applyAutoGenState();

  // Confirmation before creating
  createForm.addEventListener('submit', function(e) {
    if (autoGen.checked && !cOwner.value.trim()) {
      e.preventDefault();
      alert('Please enter Account Owner to auto-generate credentials.');
      return;
    }

    const dept = document.getElementById('Department').value;
    const pos  = document.getElementById('Position').value;
    if (dept === 'Blocked' || pos === 'Blocked') {
      e.preventDefault();
      alert('❌ Please choose a valid Department & Position.');
      return;
    }

    const owner = cOwner.value.trim();
    const uname = cUser.readOnly ? '(auto)' : (cUser.value.trim() || '(empty)');
    const pword = cPass.readOnly ? '(auto)' : (cPass.value.trim() || '(empty)');
    const msg = `Please confirm creation:\n\nOwner: ${owner}\nDepartment: ${dept}\nPosition: ${pos}\nUsername: ${uname}\nPassword: ${pword}`;
    if (!confirm(msg)) {
      e.preventDefault();
      return;
    }
  });

  // Scope everything to the Update form
  const updForm  = document.getElementById('updateForm');
  const fetchBtn = updForm.querySelector('#fetchBtn');
  const empInput = updForm.querySelector('#Employee_ID');
  const promoteBtn = updForm.querySelector('#promoteBtn');
  const demoteBtn  = updForm.querySelector('#demoteBtn');

  // Track original values for diffing
  const original = {};

  // Helper to select inside the Update form
  const sel = (id) => updForm.querySelector('#' + id);

  function setSelectValue(selectEl, value) {
    if (!selectEl) return;
    const exists = Array.from(selectEl.options).some(o => o.value === value);
    if (!exists && value && value !== 'Blocked') {
      selectEl.add(new Option(value, value));
    }
    selectEl.value = value || 'Blocked';
  }

  function clearUpdateFields() {
    sel('Account_Owner').value = '';
    sel('Username').value = '';
    sel('Password').value = '';
    setSelectValue(sel('Department'), 'Blocked');
    setSelectValue(sel('Position'), 'Blocked');
    for (const k of ['Employee_ID','Account_Owner','Username','Password','Department','Position']) {
      delete original[k];
    }
  }

  function populateFields(data) {
    sel('Account_Owner').value = data.Account_Owner ?? '';
    sel('Username').value = data.Username ?? '';
    sel('Password').value = data.Password ?? '';
    setSelectValue(sel('Department'), data.Department ?? 'Blocked');
    setSelectValue(sel('Position'), data.Position ?? 'Blocked');

    original.Employee_ID   = data.Employee_ID;
    original.Account_Owner = sel('Account_Owner').value;
    original.Username      = sel('Username').value;
    original.Password      = sel('Password').value;
    original.Department    = sel('Department').value;
    original.Position      = sel('Position').value;
  }

  function currentValues() {
    return {
      Employee_ID: parseInt(empInput.value || '0', 10),
      Account_Owner: sel('Account_Owner').value,
      Username: sel('Username').value,
      Password: sel('Password').value,
      Department: sel('Department').value,
      Position: sel('Position').value,
    };
  }

  function computeNextPosition(current, direction) {
    const order = ['Junior','Staff','Senior','Head'];
    const idx = order.indexOf(current);
    if (idx === -1) return null;
    if (direction === 'up') {
      if (idx === order.length - 1) return current; // already Head
      return order[idx + 1];
    } else {
      if (idx === 0) return current; // already Junior
      return order[idx - 1];
    }
  }

  async function applyPositionChange(direction) {
    const id = empInput.value.trim();
    if (!id) { alert('Please click Fetch first to load the account.'); return; }
    if (!original.Employee_ID) { alert('Please click Fetch first to load the account.'); return; }

    const currPos = sel('Position').value;
    const nextPos = computeNextPosition(currPos, direction);
    if (!nextPos) { alert('Invalid current position.'); return; }

    if (nextPos === currPos) {
      if (direction === 'up') alert('This is the highest promotion you can give');
      else alert('This is the lowest demotion you can give');
      return;
    }

    try {
      const res = await fetch('updateAcc.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ Employee_ID: parseInt(id,10), changes: { Position: nextPos } })
      });
      const json = await res.json().catch(() => null);
      if (!res.ok || !json || !json.ok) {
        const errMsg = (json && json.error) ? json.error : 'Update failed.';
        alert('Error: ' + errMsg);
        return;
      }
      // Update UI and originals
      sel('Position').value = nextPos;
      original.Position = nextPos;
      alert('Position updated to ' + nextPos + '.');
    } catch (e) {
      alert('Network error while updating position.');
    }
  }

  promoteBtn.addEventListener('click', () => applyPositionChange('up'));
  demoteBtn.addEventListener('click', () => applyPositionChange('down'));

  function computeDiff(orig, curr) {
    const fields = ['Account_Owner','Username','Password','Department','Position'];
    const changes = {};
    fields.forEach(f => {
      if ((orig[f] ?? '') !== (curr[f] ?? '')) changes[f] = curr[f];
    });
    return changes;
  }

  fetchBtn.addEventListener('click', async () => {
    const id = empInput.value.trim();
    if (!id) { alert('Please enter Employee ID first.'); return; }

    try {
      const res = await fetch('fetchAcc.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ Employee_ID: id })
      });

      let json = null;
      try { json = await res.json(); } catch {}

      if (!res.ok || !json || !json.ok) {
        clearUpdateFields();
        const msg = (json && json.error) ? json.error : 'Account not found or fetch failed.';
        alert('Error: ' + msg);
        return;
      }

      populateFields(json.data);
      alert('Account loaded. You can now edit fields and click Update.');
    } catch {
      clearUpdateFields();
      alert('Network error while fetching account.');
    }
  });

  // If navigated with ?employee_id=123, prefill and auto-fetch
  (function autoFetchFromQuery(){
    const params = new URLSearchParams(window.location.search);
    const qId = params.get('employee_id');
    if (qId && /^\d+$/.test(qId)) {
      empInput.value = qId.replace(/\D/g,'');
      // Trigger same behavior as clicking Fetch
      fetchBtn.click();
      // Focus the first editable field after loading
      setTimeout(() => { sel('Account_Owner').focus(); }, 600);
    }
  })();

  updForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const curr = currentValues();
    if (!curr.Employee_ID) { alert('Employee ID is required.'); return; }
    if (!original.Employee_ID) { alert('Please click Fetch first to load the account before updating.'); return; }

    const changes = computeDiff(original, curr);
    if (Object.keys(changes).length === 0) {
      alert('No changes detected. Nothing to update.');
      return;
    }

// Block "Blocked" choices
if ((changes.Department && changes.Department === 'Blocked') ||
    (changes.Position && changes.Position === 'Blocked')) {
  alert('❌ Please choose a valid Department & Position.');
  return;
}

    // Confirmation with masked password
    let msg = 'Please confirm the following changes:\n\n';
    for (const [k, v] of Object.entries(changes)) {
      const oldV = String(original[k] ?? '');
      const newV = String(v ?? '');
      const safeOld = (k === 'Password') ? '••••••' : oldV;
      const safeNew = (k === 'Password') ? '••••••' : newV;
      msg += `- ${k}: "${safeOld}" -> "${safeNew}"\n`;
    }
    if (!confirm(msg)) return;

    try {
      const res = await fetch('updateAcc.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ Employee_ID: curr.Employee_ID, changes })
      });

      let json = null;
      try { json = await res.json(); } catch {}

      if (!res.ok || !json || !json.ok) {
        const errMsg = (json && json.error) ? json.error : 'Update failed.';
        alert('Error: ' + errMsg);
        return;
      }

      alert('Update successful. Fields changed: ' + json.updated_fields.join(', '));
      Object.assign(original, changes); // keep originals in sync
    } catch {
      alert('Network error while updating account.');
    }
  });
</script>

    <div style="max-width:400px; margin:24px auto;">
        <a href="Admin_Dash.php" 
           style="display:block; text-align:center; margin-top:20px; padding:10px; background:#2980b9; color:#fff; border:none; border-radius:6px; font-size:16px; text-decoration:none;">
            Go to Dashboard
        </a>
    </div>



    </body>
</html>


