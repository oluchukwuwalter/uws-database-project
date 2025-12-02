<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Insert Record Modal</title>
  <!-- Bootstrap 5 CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    .field-row { margin-bottom: .75rem; }
    .small-note { font-size: .85rem; color: #666; }
  </style>
</head>
<body class="p-4">

  <div class="container">
    <h3 style="color:#0000FF; font-weight:100">Admin Dashboard - Manager </h3>
    <div class="mb-3">
      <label for="selectTable" class="form-label">Choose Record to add to the database</label>
      <select id="selectTable" class="form-select" aria-label="select table">
        <option value="" selected>-- select table --</option>
        <option value="car">Car</option>
        <option value="customer">Customer</option>
        <option value="staff">Staff</option>
        <option value="sales">Sales</option>
        <option value="salesTransation">Sales Transaction</option>
        <option value="services">Services</option>
      </select>
    </div>

    <button id="openModalBtn" class="btn btn-primary" disabled data-bs-toggle="modal" data-bs-target="#insertModal">Add record</button>

    <!-- area for messages -->
    <div id="msgArea" class="mt-3"></div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="insertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form id="insertForm">
          <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">Add record</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="table" id="formTable" value="">
            <div id="formFields">
              <!-- dynamic fields will be inserted here -->
            </div>
            <div id="formHelp" class="small-note mt-2">All required fields must be filled. IDs must be integers.</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button id="submitBtn" type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap bundle with Popper (CDN) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Field definitions per table: label, name, type, placeholder, required
    const tableFields = {
      car: [
        ['carID','number','carID (integer)','required'],
        ['VIN','text','VIN (unique)','required'],
        ['carMake','text','Make'],
        ['carModel','text','Model'],
        ['colour','text','Colour'],
        ['mileage','text','Mileage'],
        ['fuelType','text','Fuel type'],
        ['transmission','text','Transmission'],
        ['price','number','Price (e.g. 15000.00)'],
        ['quantityInstock','number','Quantity in stock'],
        ['purchaseDate','date','Purchase date (YYYY-MM-DD)'],
        ['bodyType','text','Body type'],
        ['engineCode','text','Engine code']
      ],
      customer: [
        ['customerID','number','customerID (integer)','required'],
        ['firstName','text','First name'],
        ['lastName','text','Last name'],
        ['houseNo','number','House number'],
        ['street','text','Street'],
        ['city','text','City'],
        ['postcode','text','Postcode'],
        ['phone','text','Phone'],
        ['email','email','Email','required']
      ],
      staff: [
        ['staffID','number','staffID (integer)','required'],
        ['firstName','text','First name','required'],
        ['lastName','text','Last name'],
        ['jobTitle','text','Job title'],
        ['phone','text','Phone'],
        ['email','email','Email']
      ],
      sales: [
        ['salesID','number','salesID (integer)','required'],
        ['paymentMethod','text','Payment method'],
        ['salePrice','number','Sale price'],
        ['saleDate','date','Sale date (YYYY-MM-DD)'],
        ['carID','number','carID (FK)'],
        ['customerID','number','customerID (FK)'],
        ['staffID','number','staffID (FK)']
      ],
      salesTransation: [
        ['transactionID','number','transactionID (integer)','required'],
        ['transactionDate','datetime-local','Transaction timestamp (optional)'],
        ['quantity','number','Quantity','required'],
        ['unitPrice','number','Unit price','required'],
        ['staffID','number','staffID (FK)'],
        ['carID','number','carID (FK)'],
        ['customerID','number','customerID (FK)']
      ],
      services: [
        ['serviceID','number','serviceID (integer)','required'],
        ['serviceDate','datetime-local','Service timestamp'],
        ['servicingCost','number','Servicing cost'],
        ['servicingType','text','Servicing type'],
        ['staffID','number','staffID (FK)'],
        ['customerID','number','customerID (FK)']
      ]
    };

    const selectTable = document.getElementById('selectTable');
    const openModalBtn = document.getElementById('openModalBtn');
    const formTable = document.getElementById('formTable');
    const formFieldsDiv = document.getElementById('formFields');
    const modalTitle = document.getElementById('modalTitle');
    const insertForm = document.getElementById('insertForm');
    const msgArea = document.getElementById('msgArea');

    selectTable.addEventListener('change', () => {
      const val = selectTable.value;
      openModalBtn.disabled = !val;
      // prepare modal fields only when opened
      if (val) {
        formTable.value = val;
        modalTitle.textContent = 'Add new ' + val;
        buildFormFields(val);
      }
    });

    function buildFormFields(table) {
      formFieldsDiv.innerHTML = '';
      const fields = tableFields[table] || [];
      fields.forEach(([name, type, placeholder, requiredFlag]) => {
        const row = document.createElement('div');
        row.className = 'field-row';
        const label = document.createElement('label');
        label.className = 'form-label';
        label.textContent = placeholder || name;
        label.setAttribute('for', 'fld_' + name);

        let input;
        if (type === 'datetime-local') {
          input = document.createElement('input');
          input.type = 'datetime-local';
        } else {
          input = document.createElement('input');
          input.type = type || 'text';
        }

        input.className = 'form-control';
        input.id = 'fld_' + name;
        input.name = name;
        if (requiredFlag === 'required') input.required = true;
        input.placeholder = placeholder || '';

        row.appendChild(label);
        row.appendChild(input);
        formFieldsDiv.appendChild(row);
      });
    }

    // handle submit via Fetch
    insertForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(insertForm); // includes the hidden 'table' field
      // convert datetime-local to MySQL friendly format if present
      if (formData.has('transactionDate')) {
        const v = formData.get('transactionDate');
        if (v) formData.set('transactionDate', v.replace('T',' '));
      }
      if (formData.has('serviceDate')) {
        const v = formData.get('serviceDate');
        if (v) formData.set('serviceDate', v.replace('T',' '));
      }

      // send to server
      try {
        const res = await fetch('insert.php', {
          method: 'POST',
          body: formData
        });
        const data = await res.json();
        if (data.success) {
          showMessage('success', data.message || 'Inserted successfully');
          // close modal
          const modalEl = document.querySelector('#insertModal');
          const modalInstance = bootstrap.Modal.getInstance(modalEl);
          modalInstance.hide();
          // optional: clear form
          insertForm.reset();
        } else {
          showMessage('danger', data.message || 'Insert failed');
        }
      } catch (err) {
        console.error(err);
        showMessage('danger', 'Request failed: ' + err.message);
      }
    });

    function showMessage(type, text) {
      msgArea.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${text}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>`;
    }
  </script>
</body>
</html>
