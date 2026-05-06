/**
 * GRAIN MILL MANAGEMENT SYSTEM
 * Main JavaScript Module (Database-Driven Version)
 */

// ============================================================
// ONLINE / OFFLINE STATUS DETECTION
// ============================================================
const API_BASE = '/grain_system/endpoints/';

async function fetchJSON(url, options = {}) {
  const res = await fetch(url, options);

  if (!res.ok) {
    let message = 'Server error';
    try {
      const text = await res.text();
      if (text) message = text;
    } catch {}
    throw new Error(message);
  }

  return res.json();
}
document.addEventListener("DOMContentLoaded", function () {

    const toggleBtn = document.getElementById("toggleFarmerForm");
    const farmerForm = document.getElementById("farmerCollapsible");

    if (toggleBtn && farmerForm) {

        toggleBtn.addEventListener("click", function () {

            farmerForm.classList.toggle("expanded");

            if (farmerForm.classList.contains("expanded")) {
                toggleBtn.textContent = "Close Form";
            } else {
                toggleBtn.textContent = "+ Register New Farmer";
            }

        });

    }

});

function updateConnectionStatus() {
  const badge = document.getElementById('connectionBadge');
  if (!badge) return;

  if (navigator.onLine) {
    badge.className = 'connection-badge online';
    badge.innerHTML = `<span class="connection-dot"></span>Online`;
  } else {
    badge.className = 'connection-badge offline';
    badge.innerHTML = `<span class="connection-dot"></span>Offline`;
  }
}

window.addEventListener('online', updateConnectionStatus);
window.addEventListener('offline', updateConnectionStatus);

document.addEventListener('DOMContentLoaded', () => {

  updateConnectionStatus();

  initLoginPage();
  initRegisterPage();
  initFarmerPage();
  initDeliveryPage();
  initPaymentPage();
  initReportsPage();
  initDashboardPage();
  setActiveNavItem();

});

// ============================================================
// NAVIGATION
// ============================================================

function setActiveNavItem() {

  const currentPage = window.location.pathname.split('/').pop();
  const navItems = document.querySelectorAll('.nav-item[data-page]');

  navItems.forEach(item => {

    item.classList.remove('active');

    if (item.dataset.page === currentPage) {
      item.classList.add('active');
    }

  });

}

// ============================================================
// LOGOUT
// ============================================================

function logout() {

  sessionStorage.clear();

  const pathDepth = window.location.pathname.split('/').filter(Boolean).length;

  window.location.href = "/grain_system/login.php";

}

// ============================================================
// LOGIN
// ============================================================

function initLoginPage() {

  const form = document.getElementById('loginForm');
  if (!form) return;

  form.addEventListener('submit', async (e) => {

    e.preventDefault();

    const email = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    if (!email || !password) {

      showAlert('loginAlert','Please fill in all fields.','error');
      return;

    }

    try {

      const data = await fetchJSON(API_BASE + 'login.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({email,password})
      });

      if(data.success){

        sessionStorage.setItem('adminUser',data.admin_name || email);

        window.location.href = "/grain_system/dashboard.php";

      }else{

        showAlert('loginAlert',data.message,'error');

      }

    }catch(err){

      showAlert('loginAlert',err.message,'error');
      console.error(err);

    }

  });

}

// ============================================================
// REGISTER ADMIN
// ============================================================

function initRegisterPage(){

  const form = document.getElementById('registerForm');
  if(!form) return;

  form.addEventListener('submit', async(e)=>{

    e.preventDefault();

    const name=document.getElementById('fullName').value.trim();
    const email=document.getElementById('email').value.trim();
    const password=document.getElementById('password').value;
    const confirm=document.getElementById('confirmPassword').value;

    if(!name || !email || !password || !confirm){

      showAlert('registerAlert','Please fill in all fields.','error');
      return;

    }

    if(password !== confirm){

      showAlert('registerAlert','Passwords do not match.','error');
      return;

    }

    try{

      const data = await fetchJSON(API_BASE+'register_admin.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({full_name:name,email,password})
      });

      if(data.success){

        showAlert('registerAlert',data.message,'success');

        setTimeout(()=>{
          window.location.href='/grain_system/dashboard.php';
        },1500);

      }else{

        showAlert('registerAlert',data.message,'error');

      }

    }catch(err){

      showAlert('registerAlert',err.message,'error');
      console.error(err);

    }

  });

}

// ============================================================
// FARMER FORM TOGGLE
// ============================================================

function initFarmerToggle(){

  const toggleBtn = document.getElementById('toggleFarmerForm');
  const farmerForm = document.getElementById('farmerCollapsible');

  if(!toggleBtn || !farmerForm) return;

  toggleBtn.addEventListener('click', () => {

    farmerForm.classList.toggle('active');

    if(farmerForm.classList.contains('active')){
      toggleBtn.textContent = "Close Form";
    } else {
      toggleBtn.textContent = "+ Register New Farmer";
    }

  });

}

document.addEventListener("DOMContentLoaded", initFarmerToggle);


// ============================================================
// FARMERS
// ============================================================

function initFarmerPage(){

  const farmerForm=document.getElementById('farmerForm');
  if(!farmerForm) return;

  farmerForm.addEventListener('submit', async(e)=>{

    e.preventDefault();
    document.addEventListener("DOMContentLoaded", loadFarmers);
    const farmer={

      fullName:document.getElementById('farmerName').value.trim(),
      phone:document.getElementById('farmerPhone').value.trim(),
      nationalId:document.getElementById('farmerNationalId').value.trim(),
      location:document.getElementById('farmerLocation').value.trim()

    };

    if(!farmer.fullName || !farmer.phone || !farmer.nationalId || !farmer.location){

      showAlert('farmerAlert','Please fill in all fields.','error');
      return;

    }

    try{

      const data=await fetchJSON(API_BASE+'register_farmer.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(farmer)
      });

      if(data.success){

        showAlert('farmerAlert',data.message,'success');

        farmerForm.reset();

        await renderFarmerTable();

      }else{

        showAlert('farmerAlert',data.message,'error');

      }

    }catch(err){

      showAlert('farmerAlert',err.message,'error');
      console.error(err);

    }

  });

  renderFarmerTable();

}

async function renderFarmerTable(){

  const tbody=document.getElementById('farmerTableBody');
  if(!tbody) return;

  try{

    const farmers=await fetchJSON(API_BASE+'get_farmers.php');

    if(!farmers.length){

      tbody.innerHTML=`<tr><td colspan="7">No farmers found</td></tr>`;
      return;

    }

    tbody.innerHTML=farmers.map((f,i)=>`

      <tr>

        <td>${i+1}</td>
        <td>${f.full_name}</td>
        <td>${f.phone}</td>
        <td>${f.national_id}</td>
        <td>${f.location}</td>
        <td><span class="badge badge-green">Active</span></td>
        <td><button onclick="deleteFarmer(${f.id})">Delete</button></td>

      </tr>

    `).join('');

  }catch(err){

    tbody.innerHTML='<tr><td colspan="7">Error loading farmers</td></tr>';
    console.error(err);

  }

}

async function deleteFarmer(id) {

    if (!confirm("Delete this farmer?")) return;

    try {

        const response = await fetch(`/grain_system/endpoints/delete_farmer.php?id=${id}`);
        const result = await response.json();

        if (result.success) {

            showAlert("Farmer deleted successfully", "success");

            loadFarmers(); // reload table

        } else {

            showAlert(result.message, "error");

        }

    } catch (error) {

        showAlert("Delete failed", "error");

    }

}
async function loadFarmers() {

    try {

        const response = await fetch("/grain_system/endpoints/get_farmers.php");
        const farmers = await response.json();

        const table = document.getElementById("farmerTableBody");

        table.innerHTML = "";

        farmers.forEach((farmer, index) => {

            table.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${farmer.full_name}</td>
                    <td>${farmer.phone}</td>
                    <td>${farmer.national_id}</td>
                    <td>${farmer.location}</td>
                    <td><span class="badge success">ACTIVE</span></td>
                    <td>
                        <button onclick="deleteFarmer(${farmer.id})">Delete</button>
                    </td>
                </tr>
            `;

        });

    } catch (error) {

        console.error("Error loading farmers", error);

    }

}
// ============================================================
// DELIVERY
// ============================================================

function initDeliveryPage(){

  const form = document.getElementById('deliveryForm');
  if(!form) return;

  populateFarmerDropdown('deliveryFarmer');

  const quantityInput = document.getElementById('deliveryQuantity');
  const priceInput = document.getElementById('deliveryPrice');
  const totalInput = document.getElementById('deliveryTotal');
  loadDeliveries();
  // ------------------------------------------------------------
  // AUTO CALCULATE TOTAL
  // ------------------------------------------------------------
  function updateTotal(){

    if(!quantityInput || !priceInput || !totalInput) return;

    const quantity = parseFloat(quantityInput.value) || 0;
    const price = parseFloat(priceInput.value) || 0;

    const total = quantity * price;

    totalInput.value = total;

  }

  if(quantityInput){
    quantityInput.addEventListener('input', updateTotal);
    quantityInput.addEventListener('change', updateTotal);
  }

  if(priceInput){
    priceInput.addEventListener('input', updateTotal);
    priceInput.addEventListener('change', updateTotal);
  }

  // run once in case values already exist
  updateTotal();

  // ------------------------------------------------------------
  // SAVE DELIVERY
  // ------------------------------------------------------------
  form.addEventListener('submit', async(e)=>{

    e.preventDefault();

    const farmerSelect = document.getElementById('deliveryFarmer');

    const quantity = parseFloat(quantityInput.value) || 0;
    const price = parseFloat(priceInput.value) || 0;
    const total = quantity * price;

    const delivery = {

      farmer_id: farmerSelect.value,
      farmerName: farmerSelect.options[farmerSelect.selectedIndex].text,
      grainType: document.getElementById('deliveryGrainType').value,
      quantity: quantity,
      pricePerKg: price,
      total_amount: total

    };

    try{

      const data = await fetchJSON(API_BASE+'register_delivery.php',{

        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(delivery)

      });

      showAlert('deliveryAlert',data.message,data.success?'success':'error');

      if(data.success){

        form.reset();

        if(totalInput){
          totalInput.value = "";
        }

        if(typeof loadDeliveries === "function"){
          loadDeliveries();
        }

      }

    }catch(err){

      showAlert('deliveryAlert',err.message,'error');

    }

  });

}
// ============================================================
// DASHBOARD
// ============================================================

async function initDashboardPage(){

  const dash=document.getElementById('dashboardHome');
  if(!dash) return;

  try{

    const stats=await fetchJSON(API_BASE+'get_dashboard_stats.php');

    setText('dashboardTotalFarmers',stats.totalFarmers);
    setText('dashboardTotalDeliveries',stats.totalDeliveries);
    setText('dashboardTotalPayments',stats.totalPayments);
    setText('dashboardProfit', "KES " + stats.profit);

  }catch(err){

    console.error(err);

  }

}

// ============================================================
// UTILITIES
// ============================================================

function showAlert(elId,message,type='success'){

  const el=document.getElementById(elId);
  if(!el) return;

  el.innerHTML=message;
  el.className=`alert alert-${type}`;
  el.style.display='block';

  setTimeout(()=>{

    el.style.display='none';

  },4000);

}

function setText(id,text){

  const el=document.getElementById(id);
  if(el) el.textContent=text;

}

async function populateFarmerDropdown(id){

  const dropdown=document.getElementById(id);
  if(!dropdown) return;

  try{

    const farmers=await fetchJSON(API_BASE+'get_farmers.php');

    dropdown.innerHTML='<option value="">Select Farmer</option>' +

      farmers.map(f=>`<option value="${f.full_name}">${f.full_name}</option>`).join('');

  }catch(err){

    console.error(err);

  }

}
function applyFilters() {

  const filters = {
    start_date: document.getElementById("filterStartDate")?.value,
    end_date: document.getElementById("filterEndDate")?.value,
    farmer_id: document.getElementById("filterFarmer")?.value,
    grain_type: document.getElementById("filterGrain")?.value
  };

  loadReportsStats(filters);
  loadDeliveryTable(filters);
  loadReportChart(filters);
}
function applyFilters() {

  const filters = {
    start_date: document.getElementById("filterStartDate")?.value,
    end_date: document.getElementById("filterEndDate")?.value,
    farmer_id: document.getElementById("filterFarmer")?.value,
    grain_type: document.getElementById("filterGrain")?.value
  };

  loadReportsStats(filters);
  loadDeliveryTable(filters);
  loadReportChart(filters);
}
async function loadChart() {

    const query = buildQuery(getFilters());
    console.log("Chart Query:", query); // DEBUG

    const res = await fetch("endpoints/get_chart_data.php?" + query);
    const data = await res.json();

    console.log("Chart Data:", data); // DEBUG

    if (!data || data.length === 0) {
        console.warn("No chart data returned");
        return;
    }

    const labels = data.map(d => d.date);
    const values = data.map(d => d.total_quantity);

    if (grainChart) {
        grainChart.destroy();
    }

    grainChart = new Chart(document.getElementById("grainChart"), {
        type: "line",
        data: {
            labels: labels,
            datasets: [{
                label: "Grain Delivered (kg)",
                data: values,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true
        }
    });
}
// ============================================================
// report stats
// ============================================================
async function loadReportsStats(filters = {}) {
  try {

    const query = buildQueryParams(filters);
    const res = await fetch(API_BASE + "get_reports_stats.php?" + query);
    const data = await res.json();

    document.getElementById("reportTotalFarmers").innerText = data.farmers;
    document.getElementById("reportTotalDeliveries").innerText = data.deliveries;
    document.getElementById("reportTotalGrain").innerText = data.grain + " kg";

    document.getElementById("reportTotalPaymentAmt").innerText =
      "KES " + Number(data.payments).toLocaleString(undefined, {
        minimumFractionDigits: 2
      });

      // Animate counters
    animateValue("reportTotalFarmers", 0, parseInt(data.farmers || 0));
    animateValue("reportTotalDeliveries", 0, parseInt(data.deliveries || 0));
    animateValue("reportTotalGrain", 0, parseInt(data.grain || 0), 800, "", " kg");
    animateValue("reportTotalPaymentAmt", 0, parseInt(data.payments || 0), 800, "KES ");
    animateValue("reportProfit", 0, parseInt(data.profit || 0), 800, "KES ");

    // Daily / Weekly / Monthly (combined text)
    document.getElementById("dailyCard").innerText =
        `${data.daily_qty || 0} kg / KES ${Number(data.daily_amount || 0).toLocaleString()}`;

    document.getElementById("weeklyCard").innerText =
        `${data.weekly_qty || 0} kg / KES ${Number(data.weekly_amount || 0).toLocaleString()}`;

    document.getElementById("monthlyCard").innerText =
        `${data.monthly_qty || 0} kg / KES ${Number(data.monthly_amount || 0).toLocaleString()}`;

    // NEW TOTALS
    document.getElementById("dailyTotal").innerText =
      "KES " + Number(data.daily_amount).toLocaleString();

    document.getElementById("weeklyTotal").innerText =
      "KES " + Number(data.weekly_amount).toLocaleString();

    document.getElementById("monthlyTotal").innerText =
      "KES " + Number(data.monthly_amount).toLocaleString();

    document.getElementById("reportProfit").innerText =
  "KES " + Number(data.profit).toLocaleString();

  } catch (err) {
    console.error("Reports Stats Error:", err);
  }
}
let reportChart;

async function loadReportChart(filters = {}) {
  try {

    const query = buildQueryParams(filters);
    const res = await fetch(API_BASE + "get_reports_chart.php?" + query);
    const data = await res.json();

    const labels = data.map(item => item.date);
    const values = data.map(item => item.total);

    const ctx = document.getElementById("reportChart");

    if (!ctx) return;

    if (reportChart) {
      reportChart.destroy();
    }

    reportChart = new Chart(ctx, {
      type: "line",
      data: {
        labels: labels,
        datasets: [{
          label: "Daily Revenue (KES)",
          data: values,
          borderWidth: 2,
          tension: 0.3,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: true }
        }
      }
    });

  } catch (err) {
    console.error("Chart Load Error:", err);
  }
}
function initReportsPage() {

  const page = document.getElementById("reportsPage");
  if (!page) return;

  loadReportsStats();
  loadDeliveryTable();
  loadReportChart();
  loadPaymentChart();

}
// ============================================================
// LOAD & DISPLAY DELIVERIES
// ============================================================

async function loadDeliveryTable(filters = {}) {
  try {

    const query = buildQueryParams(filters);
    const res = await fetch(API_BASE + "get_reports_deliveries.php?" + query);
    const data = await res.json();

    let html = "";

    if (!data.length) {
      html = `<tr><td colspan="7">No records found</td></tr>`;
    } else {

      data.forEach(row => {

        html += `
          <tr>
            <td>${row.id}</td>
            <td>${row.full_name}</td>
            <td>${row.grain_type}</td>
            <td>${row.quantity} kg</td>
            <td>KES ${Number(row.rate).toLocaleString()}</td>
            <td>KES ${Number(row.total_amount).toLocaleString()}</td>
            <td>${row.delivery_date ?? ''}</td>
          </tr>
        `;

      });

    }

    document.getElementById("reportDeliveryBody").innerHTML = html;

  } catch (err) {
    console.error("Delivery Table Error:", err);
  }
}
function buildQueryParams(filters = {}) {
  const params = new URLSearchParams();

  if (filters.start_date) params.append("start_date", filters.start_date);
  if (filters.end_date) params.append("end_date", filters.end_date);
  if (filters.farmer_id) params.append("farmer_id", filters.farmer_id);
  if (filters.grain_type) params.append("grain_type", filters.grain_type);

  return params.toString();
}
document.addEventListener("DOMContentLoaded", () => {

  const filterBtn = document.getElementById("applyFilterBtn");

  if (filterBtn) {
    filterBtn.addEventListener("click", applyFilters);
  }

});
async function loadPaymentChart() {
  try {

    const res = await fetch(API_BASE + "get_payment_stats.php");
    const data = await res.json();

    const ctx = document.getElementById("paymentChart");

    if (!ctx) return;

    new Chart(ctx, {
      type: "doughnut",
      data: {
        labels: ["Paid", "Pending"],
        datasets: [{
          data: [data.paid, data.pending]
        }]
      }
    });

  } catch (err) {
    console.error(err);
  }
}
function animateValue(elementId, start, end, duration = 800, prefix = "", suffix = "") {
    const el = document.getElementById(elementId);
    if (!el) return;

    let startTime = null;

    const step = (currentTime) => {
        if (!startTime) startTime = currentTime;

        const progress = Math.min((currentTime - startTime) / duration, 1);

        const value = Math.floor(progress * (end - start) + start);

        el.innerText = prefix + value.toLocaleString() + suffix;

        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };

    requestAnimationFrame(step);
}
function animateValue(elementId, start, end, duration = 800, prefix = "", suffix = "") {
    const el = document.getElementById(elementId);
    if (!el) return;

    el.classList.add("updating");

    let startTime = null;

    const step = (currentTime) => {
        if (!startTime) startTime = currentTime;

        const progress = Math.min((currentTime - startTime) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);

        el.innerText = prefix + value.toLocaleString() + suffix;

        if (progress < 1) {
            requestAnimationFrame(step);
        } else {
            el.classList.remove("updating");
        }
    };

    requestAnimationFrame(step);
}