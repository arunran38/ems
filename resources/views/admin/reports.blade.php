@extends('layouts.admin')

@section('content')
<style>
    .report-container {
        padding: 20px;
        background: #f8f9fa;
        min-height: 100vh;
    }
    .search-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    .search-box {
        display: flex;
        gap: 10px;
        max-width: 600px;
    }
    .search-box input {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s;
    }
    .search-box input:focus {
        border-color: #4e73df;
        outline: none;
    }
    .search-box button {
        padding: 12px 25px;
        background: #4e73df;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }
    .search-box button:hover {
        background: #2e59d9;
    }
    .datasheet-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        display: none;
        animation: slideUp 0.5s ease-out;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .datasheet-header {
        border-bottom: 2px solid #f8f9fa;
        padding-bottom: 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .datasheet-header h2 {
        margin: 0;
        color: #333;
    }
    .status-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        background: #e1f6e1;
        color: #2e7d32;
    }
    .datasheet-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }
    .data-item {
        padding: 15px;
        background: #fcfcfc;
        border-radius: 10px;
        border: 1px solid #f1f1f1;
    }
    .data-label {
        color: #888;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    .data-value {
        color: #2c3e50;
        font-size: 1.1rem;
        font-weight: 600;
    }
    .metrics-container {
        margin-top: 30px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .metric-card {
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        color: white;
    }
    .metric-salary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
    .metric-attendance { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
    .metric-leaves { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
    
    .metric-val { font-size: 2rem; font-weight: 700; margin: 5px 0; }
    .metric-label { font-size: 0.9rem; opacity: 0.9; }

    #loading {
        display: none;
        text-align: center;
        padding: 20px;
        color: #4e73df;
    }
    #no-results {
        display: none;
        text-align: center;
        padding: 20px;
        background: #fff3f3;
        color: #c0392b;
        border-radius: 8px;
    }
</style>

<div class="report-container">
    <div class="search-section">
        <h1>Employee Reports</h1>
        <p>Search by employee name or email to view detailed datasheet</p>
        <div class="search-box">
            <input type="text" id="employee-search" placeholder="Type name or email..." autocomplete="off">
            <button id="search-btn">Search</button>
        </div>
    </div>

    <div id="loading">Searching...</div>
    <div id="no-results">No employee found with that name or email.</div>

    <!-- Results List Section -->
    <div id="results-list" style="display:none; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px;">
        <h3 style="margin-top:0;">Search Results</h3>
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align:left; border-bottom: 2px solid #f8f9fa;">
                    <th style="padding:10px;">Name</th>
                    <th style="padding:10px;">Email</th>
                    <th style="padding:10px;">Designation</th>
                    <th style="padding:10px;">Action</th>
                </tr>
            </thead>
            <tbody id="results-body">
                <!-- Results will be injected here -->
            </tbody>
        </table>
    </div>

    <div id="datasheet" class="datasheet-card">
        <div class="datasheet-header">
            <div>
                <button id="back-to-search" style="background:#f8f9fa; border:1px solid #ddd; padding:5px 15px; border-radius:6px; cursor:pointer; margin-bottom:15px; color:#555;">
                    <i class="fas fa-arrow-left"></i> Back to Search
                </button>
                <h2 id="ds-name">Employee Name</h2>
                <span id="ds-role" class="status-badge">Designation</span>
            </div>
            <div style="text-align:right;">
                <div style="margin-bottom:10px;">
                    <select id="filter-month" style="padding:8px; border-radius:6px; border:1px solid #ddd;">
                        <option value="">All Months</option>
                        <option value="January">January</option>
                        <option value="February">February</option>
                        <option value="March">March</option>
                        <option value="April">April</option>
                        <option value="May">May</option>
                        <option value="June">June</option>
                        <option value="July">July</option>
                        <option value="August">August</option>
                        <option value="September">September</option>
                        <option value="October">October</option>
                        <option value="November">November</option>
                        <option value="December">December</option>
                    </select>
                    <select id="filter-year" style="padding:8px; border-radius:6px; border:1px solid #ddd;">
                        <option value="">All Years</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="datasheet-grid">
            <div class="data-item">
                <div class="data-label">Email Address</div>
                <div class="data-value" id="ds-email">-</div>
            </div>
            <div class="data-item">
                <div class="data-label">Phone Number</div>
                <div class="data-value" id="ds-phone">-</div>
            </div>
            <div class="data-item">
                <div class="data-label">Date of Joining</div>
                <div class="data-value" id="ds-joining">-</div>
            </div>
            <div class="data-item">
                <div class="data-label">Designation</div>
                <div class="data-value" id="ds-designation">-</div>
            </div>
        </div>

        <div class="metrics-container">
            <div class="metric-card metric-salary">
                <div class="metric-label">Net Salary</div>
                <div class="metric-val" id="ds-salary">₹ 0</div>
                <div class="metric-label" id="salary-context">Period Total</div>
            </div>
            <div class="metric-card metric-attendance">
                <div class="metric-label">Total Attendance</div>
                <div class="metric-val" id="ds-attendance">0</div>
                <div class="metric-label">Days Present</div>
            </div>
            <div class="metric-card metric-leaves">
                <div class="metric-label">Approved Leaves</div>
                <div class="metric-val" id="ds-leaves">0</div>
                <div class="metric-label">Total Days</div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let searchResults = [];
    let currentEmployee = null;

    function performSearch() {
        const query = $('#employee-search').val();
        if (query.length < 2) return;

        $('#loading').show();
        $('#no-results').hide();
        $('#results-list').hide();
        $('#datasheet').hide();
        $('.search-section').show();

        $.ajax({
            url: "{{ route('search.reports') }}",
            type: "GET",
            data: { search: query },
            success: function(response) {
                $('#loading').hide();
                if (response.success && response.data.length > 0) {
                    searchResults = response.data;
                    let tableRows = '';
                    
                    response.data.forEach((emp, index) => {
                        tableRows += `
                            <tr style="border-bottom: 1px solid #f1f1f1;">
                                <td style="padding:10px;">${emp.name}</td>
                                <td style="padding:10px;">${emp.email}</td>
                                <td style="padding:10px;">${emp.designation}</td>
                                <td style="padding:10px;">
                                    <button class="view-ds-btn" data-index="${index}" style="background:#4e73df; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;">View Datasheet</button>
                                </td>
                            </tr>
                        `;
                    });

                    $('#results-body').html(tableRows);
                    $('#results-list').fadeIn();
                } else {
                    $('#no-results').show();
                }
            },
            error: function() {
                $('#loading').hide();
                alert('An error occurred during search.');
            }
        });
    }

    function calculateMetrics() {
        if (!currentEmployee) return;

        const month = $('#filter-month').val();
        const year = $('#filter-year').val();

        // Calculate Salary (sum of all records matching filter)
        let salarySum = 0;
        if (currentEmployee.salaries) {
            currentEmployee.salaries.forEach(s => {
                // salary_month is stored as 'Y-m-01'
                const sDate = new Date(s.salary_month);
                const sMonth = sDate.toLocaleString('default', { month: 'long' });
                const sYear = sDate.getFullYear().toString();

                const matchMonth = !month || sMonth === month;
                const matchYear = !year || sYear === year;
                
                if (matchMonth && matchYear) {
                    salarySum += parseFloat(s.net_salary || 0);
                }
            });
        }
        $('#ds-salary').text('₹' + salarySum.toFixed(2));

        // Calculate Attendance
        let attendanceCount = 0;
        if (currentEmployee.attendance) {
            currentEmployee.attendance.forEach(a => {
                const date = new Date(a.date);
                const aMonth = date.toLocaleString('default', { month: 'long' });
                const aYear = date.getFullYear().toString();
                
                const matchMonth = !month || aMonth === month;
                const matchYear = !year || aYear === year;
                if (matchMonth && matchYear && a.status === 'present') {
                    attendanceCount++;
                }
            });
        }
        $('#ds-attendance').text(attendanceCount);

        // Calculate Leaves
        let leaveDays = 0;
        if (currentEmployee.leaves) {
            currentEmployee.leaves.forEach(l => {
                const date = new Date(l.from_date);
                const lMonth = date.toLocaleString('default', { month: 'long' });
                const lYear = date.getFullYear().toString();

                const matchMonth = !month || lMonth === month;
                const matchYear = !year || lYear === year;
                if (matchMonth && matchYear && l.status === 'approved') {
                    leaveDays += parseInt(l.number_of_days || 0);
                }
            });
        }
        $('#ds-leaves').text(leaveDays);
    }

    function showDatasheet(index) {
        currentEmployee = searchResults[index];
        if (!currentEmployee) return;

        // Reset filters
        $('#filter-month').val('');
        $('#filter-year').val('');

        // Hide search view
        $('.search-section').fadeOut(200);
        $('#results-list').fadeOut(200, function() {
            // Populate datasheet static info
            $('#ds-name').text(currentEmployee.name);
            $('#ds-email').text(currentEmployee.email);
            $('#ds-phone').text(currentEmployee.phone_number || 'N/A');
            $('#ds-joining').text(currentEmployee.date_of_joining);
            $('#ds-designation').text(currentEmployee.designation);
            $('#ds-role').text(currentEmployee.designation);

            // Calculate initial metrics
            calculateMetrics();

            // Show datasheet
            $('#datasheet').fadeIn();
            window.scrollTo(0, 0);
        });
    }

    $(document).on('click', '.view-ds-btn', function() {
        const index = $(this).data('index');
        showDatasheet(index);
    });

    $('#back-to-search').on('click', function() {
        $('#datasheet').fadeOut(200, function() {
            $('.search-section').fadeIn();
            $('#results-list').fadeIn();
        });
    });

    $('#filter-month, #filter-year').on('change', calculateMetrics);

    $('#search-btn').on('click', performSearch);
    
    $('#employee-search').on('keyup', function(e) {
        const query = $(this).val();
        if (query.length >= 2) {
            performSearch();
        } else {
            $('#results-list').hide();
            $('#datasheet').hide();
            $('#no-results').hide();
            $('.search-section').show();
        }
    });

    $('#employee-search').on('keypress', function(e) {
        if (e.which == 13) {
            performSearch();
        }
    });
});
</script>
@endsection
