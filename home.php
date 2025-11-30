<?php include 'db_connect.php' ?>
<style>
   
</style>

<div class="container-fluid">
			<div class="col-lg-12">
			<div class="card dashboard">
				<div class="card-body">
			
						<marquee behavior="alternate" style="color:red; font-weight: 400; font-size: 16px;" scrolldelay="300">Alert : Welcome to Lens Polytechnic Cooperative Loan Management System.</marquee>
				</div>

				<hr>
				<div class="row ml-2 mr-2">
				<div class="col-md-4">
                        <div class="card bg-primary text-white mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-3">
                                        <div class="text-white-75 ">contributions</div>
                                        <div class="text-lg font-weight-bold">
                                        	<?php 
                                        	$payments = $conn->query("SELECT sum(contribution_amount) as total FROM contributions");
                                        	echo $payments->num_rows > 0 ? number_format($payments->fetch_array()['total'],2) : "0.00";
                                        	 ?>
                                        		
                                    	</div>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class=" text-white stretched-link" href="index.php?page=contributions">View Contributions</a>
                                <div class=" text-white">
                                	
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="col-md-4">
                        <div class="card bg-success text-white mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-3">
                                        <div class="text-white-75 ">Borrowers</div>
                                        <div class="text-lg font-weight-bold">
                                        	<?php 
                                        	$borrowers = $conn->query("SELECT * FROM loans");
                                        	echo $borrowers->num_rows > 0 ? $borrowers->num_rows : "0";
                                        	 ?>
                                        		
                                    	</div>
                                    </div>
                                   
                                </div>
                            </div>
                          
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class=" text-white stretched-link" href="index.php?page=view_loan">View Borrowers</a>
                                <div class=" text-white">
                                	
                                </div>
                            </div>
                        </div>
                    </div>

                  <div class="col-md-4">
                        <div class="card bg-warning text-white mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-3">
                                        <div class="text-white-75 ">Active Loans</div>
                                        <div class="text-lg font-weight-bold">
                                        	<?php 
                                        	$loans = $conn->query("SELECT * FROM loans where status = 'active'");
                                        	echo $loans->num_rows > 0 ? $loans->num_rows : "0";
                                        	 ?>
                                        		
                                    	</div>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="text-white stretched-link" href="index.php?page=loans">View Loan List</a>
                                <div class=" text-white">
                                	
                                </div>
                            </div>
                        </div>
                    </div>
                 
				</div>
			</div>
			
		</div>
        
		</div>
