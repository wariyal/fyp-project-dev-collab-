<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DevCollab | Freelance Dashboard</title>
  <link rel="stylesheet" href="{{ url('/assets/css/freelancer/freelancedashboard.css') }}" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>DevCollab</h2>
      <nav>
        <a href="#">📊 Dashboard</a>
        <a href="#">🎯 My Gigs</a>
        <a href="#">📦 Orders</a>
        <a href="#">💬 Messages</a>
        <a href="#">💰 Earnings</a>
        <a href="#">📈 Analytics</a>
        <a href="#">⚙️ Settings</a>
        <a href="/freelance//freelancelogin.html">🚪 Logout</a>
      </nav>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <input type="text" class="search-bar" placeholder="🔍 Search gigs, orders..." />
        <!-- Topbar mein Switch Button -->
<div class="top-actions">
  <button class="switch-btn">🔁 Switch to Client</button>
  <span class="notification">🔔</span>
  <img src="https://i.pravatar.cc/40" alt="Profile" />
</div>

      </header>

      <section class="overview">
        <div class="card">🧾 Orders: <strong>15</strong></div>
        <div class="card">💵 Earnings: <strong>$3,240</strong></div>
        <div class="card">⭐ Rating: <strong>4.9</strong></div>
        <div class="card">📈 Views: <strong>12.8K</strong></div>
      </section>

      <section class="charts">
        <div class="chart-card">
          <h3>Earnings Overview</h3>
          <canvas id="earningsChart" class="chart-placeholder"></canvas>
        </div>
        <div class="chart-card">
          <h3>Order Stats</h3>
          <canvas id="ordersChart" class="chart-placeholder"></canvas>
        </div>
      </section>

      <section class="active-gigs">
        <h3>🧩 Active Gigs</h3>
        <div class="gigs">
          <div class="gig">
            <h4>Design Website UI</h4>
            <p>$150 • 3 orders in queue</p>
          </div>
          <div class="gig">
            <h4>Build Flutter App</h4>
            <p>$250 • 1 order in queue</p>
          </div>
        </div>
      </section>

      <section class="recent-orders">
        <h3>📦 Recent Orders</h3>
        <table>
          <thead>
            <tr>
              <th>Client</th>
              <th>Gig</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Ali Khan</td>
              <td>Landing Page Design</td>
              <td>$100</td>
              <td><span class="status completed">Completed</span></td>
            </tr>
            <tr>
              <td>Sana M.</td>
              <td>Logo Design</td>
              <td>$80</td>
              <td><span class="status pending">Pending</span></td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>

  <script>
    const earningsCtx = document.getElementById('earningsChart').getContext('2d');
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');

    new Chart(earningsCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Earnings ($)',
          data: [200, 450, 600, 800, 1200, 1500],
          borderColor: '#4caf50',
          backgroundColor: 'rgba(76, 175, 80, 0.1)',
          fill: true,
          tension: 0.3,
          pointBackgroundColor: '#4caf50'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { labels: { color: 'white' } } },
        scales: {
          x: { ticks: { color: '#ccc' }, grid: { color: '#333' } },
          y: { ticks: { color: '#ccc' }, grid: { color: '#333' } }
        }
      }
    });

    new Chart(ordersCtx, {
      type: 'bar',
      data: {
        labels: ['Completed', 'Pending', 'Cancelled'],
        datasets: [{
          label: 'Orders',
          data: [12, 4, 2],
          backgroundColor: ['#4caf50', '#f9a825', '#e53935']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { ticks: { color: '#ccc' }, grid: { color: '#333' } },
          y: { ticks: { color: '#ccc' }, grid: { color: '#333' } }
        }
      }
    });
  </script>
</body>
<script>
  document.querySelector('.switch-btn').addEventListener('click', () => {
    window.location.href = '{{ url('/client/dashboard') }}'; // adjust path
  });
</script>

</html>