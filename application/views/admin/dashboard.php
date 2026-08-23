				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
                   <div class="col">
					 <div class="card radius-10 border-start border-0 border-4 border-info">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div>
									<p class="mb-0 text-secondary">Total Students</p>
									<h4 class="my-1 text-info">1,250</h4>
									<p class="mb-0 font-13 text-success"><i class="bx bx-up-arrow-alt"></i> +3.5% this term</p>
								</div>
								<div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bxs-group'></i>
								</div>
							</div>
						</div>
					 </div>
				   </div>
				   <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-danger">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Total Teachers</p>
								   <h4 class="my-1 text-danger">84</h4>
								   <p class="mb-0 font-13 text-secondary">Active staff members</p>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bxs-user-badge'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				  <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-success">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Attendance Rate</p>
								   <h4 class="my-1 text-success">96.8%</h4>
								   <p class="mb-0 font-13 text-success"><i class="bx bx-up-arrow-alt"></i> +1.2% today</p>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class='bx bxs-calendar-check' ></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				  <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-warning">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Fee Collection</p>
								   <h4 class="my-1 text-warning">$54,800</h4>
								   <p class="mb-0 font-13 text-success"><i class="bx bx-up-arrow-alt"></i> 85% collected</p>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bxs-wallet'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div> 
				</div><!--end row-->

				<div class="row">
                   <div class="col-12 col-lg-8 d-flex">
                      <div class="card radius-10 w-100">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">Fee & Attendance Overview</h6>
								</div>
								<div class="dropdown ms-auto">
									<a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
									</a>
									<ul class="dropdown-menu">
										<li><a class="dropdown-item" href="javascript:;">This Month</a></li>
										<li><a class="dropdown-item" href="javascript:;">This Term</a></li>
										<li><a class="dropdown-item" href="javascript:;">This Year</a></li>
									</ul>
								</div>
							</div>
						</div>
						  <div class="card-body">
							<div class="d-flex align-items-center ms-auto font-13 gap-2 mb-3">
								<span class="border px-1 rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #14abef"></i>Fees</span>
								<span class="border px-1 rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #ffc107"></i>Attendance</span>
							</div>
							<div class="chart-container-1">
								<canvas id="chart1"></canvas>
							  </div>
						  </div>
						  <div class="row row-cols-1 row-cols-md-3 row-cols-xl-3 g-0 row-group text-center border-top">
							<div class="col">
							  <div class="p-3">
								<h5 class="mb-0">1,250</h5>
								<small class="mb-0">Total Enrolled</small>
							  </div>
							</div>
							<div class="col">
							  <div class="p-3">
								<h5 class="mb-0">96.8%</h5>
								<small class="mb-0">Avg Attendance</small>
							  </div>
							</div>
							<div class="col">
							  <div class="p-3">
								<h5 class="mb-0">$54.8K</h5>
								<small class="mb-0">Fees Received</small>
							  </div>
							</div>
						  </div>
					  </div>
				   </div>
				   <div class="col-12 col-lg-4 d-flex">
                       <div class="card radius-10 w-100">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">Class Distribution</h6>
								</div>
								<div class="dropdown ms-auto">
									<a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
									</a>
									<ul class="dropdown-menu">
										<li><a class="dropdown-item" href="javascript:;">Primary</a></li>
										<li><a class="dropdown-item" href="javascript:;">Secondary</a></li>
										<li><a class="dropdown-item" href="javascript:;">Higher Secondary</a></li>
									</ul>
								</div>
							</div>
						</div>
						   <div class="card-body">
							<div class="chart-container-2">
								<canvas id="chart2"></canvas>
							  </div>
						   </div>
						   <ul class="list-group list-group-flush">
							<li class="list-group-item d-flex bg-transparent justify-content-between align-items-center border-top">Primary (Grade 1-5) <span class="badge bg-success rounded-pill">450</span>
							</li>
							<li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">Middle (Grade 6-8) <span class="badge bg-danger rounded-pill">380</span>
							</li>
							<li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">Secondary (Grade 9-10) <span class="badge bg-primary rounded-pill">260</span>
							</li>
							<li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">Higher Secondary (Grade 11-12) <span class="badge bg-warning text-dark rounded-pill">160</span>
							</li>
						</ul>
					   </div>
				   </div>
				</div><!--end row-->

				 <div class="card radius-10">
					<div class="card-header">
						<div class="d-flex align-items-center">
							<div>
								<h6 class="mb-0">Recent Student Admissions</h6>
							</div>
							<div class="dropdown ms-auto">
								<a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
								</a>
								<ul class="dropdown-menu">
									<li><a class="dropdown-item" href="javascript:;">View All</a></li>
									<li><a class="dropdown-item" href="javascript:;">Export Excel</a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
						   <table class="table align-middle mb-0">
							<thead class="table-light">
							 <tr>
							   <th>Student Name</th>
							   <th>Photo</th>
							   <th>Roll No / ID</th>
							   <th>Class</th>
							   <th>Status</th>
							   <th>Fee Status</th>
							   <th>Admission Date</th>
							 </tr>
							 </thead>
							 <tbody>
							 <tr>
							  <td>Alex Morgan</td>
							  <td><img src="<?= base_url('assets/images/avatars/avatar-1.png'); ?>" class="product-img-2 rounded-circle" alt="student"></td>
							  <td>#SCH-1001</td>
							  <td>Grade 10 - A</td>
							  <td><span class="badge bg-gradient-quepal text-white shadow-sm w-100">Active</span></td>
							  <td><span class="badge bg-success">Paid</span></td>
							  <td>03 Feb 2026</td>
							 </tr>
							 <tr>
							  <td>Sarah Connor</td>
							  <td><img src="<?= base_url('assets/images/avatars/avatar-2.png'); ?>" class="product-img-2 rounded-circle" alt="student"></td>
							  <td>#SCH-1002</td>
							  <td>Grade 8 - B</td>
							  <td><span class="badge bg-gradient-quepal text-white shadow-sm w-100">Active</span></td>
							  <td><span class="badge bg-warning text-dark">Pending</span></td>
							  <td>05 Feb 2026</td>
							 </tr>
							 <tr>
							  <td>Michael Brown</td>
							  <td><img src="<?= base_url('assets/images/avatars/avatar-3.png'); ?>" class="product-img-2 rounded-circle" alt="student"></td>
							  <td>#SCH-1003</td>
							  <td>Grade 6 - A</td>
							  <td><span class="badge bg-gradient-quepal text-white shadow-sm w-100">Active</span></td>
							  <td><span class="badge bg-success">Paid</span></td>
							  <td>06 Feb 2026</td>
							 </tr>
							 <tr>
							  <td>Emily Watson</td>
							  <td><img src="<?= base_url('assets/images/avatars/avatar-4.png'); ?>" class="product-img-2 rounded-circle" alt="student"></td>
							  <td>#SCH-1004</td>
							  <td>Grade 9 - C</td>
							  <td><span class="badge bg-gradient-quepal text-white shadow-sm w-100">Active</span></td>
							  <td><span class="badge bg-success">Paid</span></td>
							  <td>14 Feb 2026</td>
							 </tr>
							 <tr>
							  <td>David Miller</td>
							  <td><img src="<?= base_url('assets/images/avatars/avatar-5.png'); ?>" class="product-img-2 rounded-circle" alt="student"></td>
							  <td>#SCH-1005</td>
							  <td>Grade 7 - A</td>
							  <td><span class="badge bg-gradient-blooker text-white shadow-sm w-100">Under Review</span></td>
							  <td><span class="badge bg-danger">Unpaid</span></td>
							  <td>18 Feb 2026</td>
							 </tr>
						    </tbody>
						  </table>
						</div>
					 </div>
				</div>
