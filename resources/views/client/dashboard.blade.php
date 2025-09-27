<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Client Dashboard | DevCollab</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="{{ url('/assets/css/freelancer/clientdashboard.css')}}" />

</head>
<body>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>DevCollab</h2>
      <nav>
        <a href="#">📊 Dashboard</a>
        <a href="#">📝 My Projects</a>
        <a href="#">📥 Proposals</a>
        <a href="#">💬 Messages</a>
        <a href="#">💸 Budget</a>
        <a href="#">⚙️ Settings</a>
        <a href="/freelance//freelancelogin.html">🚪 Logout</a>
      </nav>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <input type="text" class="search-bar" placeholder="🔍 Search freelancers, projects..." />
        <div class="top-actions">
          <button class="switch-btn">🔁 Freelancer View</button>
          <span>🔔</span>
          <img src="https://i.pravatar.cc/40" alt="Profile" />
        </div>
      </header>

      <section class="overview">
        <div class="card">📁 Projects<br><strong>4 Active</strong></div>
        <div class="card">📥 Proposals<br><strong>12 Received</strong></div>
        <div class="card">⏱ Response Time<br><strong>3 hrs</strong></div>
        <div class="card">💰 Budget Used<br><strong>$1,500</strong></div>
      </section>

      <section class="charts">
        <div class="chart-card">
          <h3>💰 Budget Overview</h3>
          <br>
          <canvas id="budgetChart"></canvas>
        </div>
        <div class="chart-card">
          <h3>📈 Proposal Trends</h3>
          <br>
          <canvas id="proposalChart"></canvas>
        </div>
      </section>

      <section class="recent-projects">
        <h3>📋 Recent Projects</h3>
        <ul>
          <li><strong>Mobile App Development</strong> – 2 days ago – 5 proposals</li>
          <li><strong>Marketing Website</strong> – 5 days ago – 3 proposals</li>
        </ul>
      </section>

      <section class="recent-proposals">
        <h3>📥 Recent Proposals</h3>
        <br>
        <table>
          <thead>
            <tr>
              <th>Freelancer</th>
              <th>Project</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Usman J.</td>
              <td>Mobile App</td>
              <td>$400</td>
              <td><span class="status pending">Pending</span></td>
            </tr>
            <tr>
              <td>Maria S.</td>
              <td>Marketing Website</td>
              <td>$250</td>
              <td><span class="status reviewed">Reviewed</span></td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>

  <script>
    document.querySelector('.switch-btn').addEventListener('click', () => {
      window.location.href = '{{ url('/freelance/dashboard') }}';
    });

    // Budget Chart
    new Chart(document.getElementById('budgetChart'), {
      type: 'doughnut',
      data: {
        labels: ['Used Budget', 'Remaining'],
        datasets: [{
          label: 'Budget',
          data: [1500, 3500],
          backgroundColor: ['#ef5350', '#66bb6a']
        }]
      },
      options: {
        plugins: {
          legend: {
            labels: { color: '#fff' }
          }
        }
      }
    });

    // Proposal Chart
    new Chart(document.getElementById('proposalChart'), {
      type: 'bar',
      data: {
        labels: ['Week 1', 'Week 2', 'Week 3'],
        datasets: [{
          label: 'Proposals',
          data: [5, 7, 12],
          backgroundColor: '#fbc02d'
        }]
      },
      options: {
        plugins: {
          legend: {
            labels: { color: '#fff' }
          }
        },
        scales: {
          x: {
            ticks: { color: '#ccc' },
            grid: { color: '#333' }
          },
          y: {
            ticks: { color: '#ccc' },
            grid: { color: '#333' }
          }
        }
      }
    });
  </script>
</body>
</html>