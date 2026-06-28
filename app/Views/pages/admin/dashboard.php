<?= $this->extend('all_template/layout') ?>
<?= $this->section('main_content') ?>
<!--Dashboard-->
<div class="container">
  <!--Statistics-->
  <div class="row">
    <!-- Total Courses -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-book-open-page-variant text-info"
              style="font-size:42px;"></i>

            <div class="text-muted fw-semibold mt-2">
              Total Courses
            </div>
          </div>

          <div class="text-center">
            <h2 class="fw-bold text-primary">
              <?= $totalCourses ?>
            </h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Donation Category -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-heart-multiple text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Donation Category</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-primary"><?= $totalDonationCategory ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Total Donners -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-account-heart text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Total Donners</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-warning"><?= $totalDoners ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Donation payment -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-cash-multiple text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Donation payment</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-info">PKR <?= number_format($totalamount, 2); ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Job Applications -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-briefcase-account text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Job Applications</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-warning"><?= $jobApplications ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Teachers -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-account-tie text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Teachers</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-info"><?= $total_teachers ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Registered Childs -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-account-child text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Registered Childs</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-primary"><?= $totalStudents ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Assigned Students -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-account-check text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Assigned Students</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-success"><?= $student_assigned ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Total Users -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-account-group text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Total Users</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-warning"><?= $totalUsers ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Bank Accounts -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-bank text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Bank Accounts</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-info"><?= $total_bank ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Total Products -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-package-variant text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Total Products</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-primary"><?= $totalUsers ?></h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Certified Students -->
    <div class="col-md-3 mb-2">
      <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <i class="mdi mdi-certificate text-info" style="font-size:42px;"></i>
            <div class="text-muted fw-semibold mt-2">Certified Students</div>
          </div>
          <div class="text-center">
            <h2 class="fw-bold text-success"><?= $totalUsers ?></h2>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--Charts-->
  <div class="row mt-4">
    <div class="col-lg-7">
      <canvas id="studentProgress"></canvas>
    </div>
    <div class="col-md-5 text-center">
      <h4 class="text-primary mt-2 mb-2">Summary Status</h4>
      <div class="status-summary-chart-wrapper">
        <canvas id="classDistribution" style="max-height: 300px; height: 300px;"></canvas>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('extraScript') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Student Progress Chart
    var ctxLine = document.getElementById('studentProgress').getContext('2d');
    new Chart(ctxLine, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        datasets: [{
          label: 'Student Progress',
          data: [20, 35, 40, 55, 60, 65, 70],
          borderColor: 'rgba(54, 162, 235, 1)',
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          fill: true,
        }]
      },
      options: {
        responsive: true,
        scales: {
          x: {
            beginAtZero: true
          },
          y: {
            beginAtZero: true
          }
        }
      }
    });

    // Class Distribution Chart
    var ctxDoughnut = document.getElementById('classDistribution').getContext('2d');
    new Chart(ctxDoughnut, {
      type: 'doughnut',
      data: {
        labels: ['Courses', 'Donations', 'Teachers', 'Students'],
        datasets: [{
          data: [25, 20, 15, 40],
          backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top'
          }
        }
      }
    });
  });
</script>
<?= $this->endSection() ?>