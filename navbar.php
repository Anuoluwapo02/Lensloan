<style>
  /* Sidebar Styling */
  #sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: white;
      transition: all 0.3s;
      z-index: 1000;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
      padding-top: 20px;
  }

  .sidebar-list {
      padding: 10px;
  }

  .nav-item {
      display: block;
      padding: 10px 15px;
      color: black;
      text-decoration: none;
      font-size: 16px;
      transition: 0.3s;
  }

  .nav-item:hover, .nav-item.active {
      background: #007bff;
      color: white;
  }

  /* Adjust Content Area */
  #content {
      margin-left: 250px;
      padding: 20px;
      transition: 0.3s;
  }

  /* Responsive Sidebar */
  @media screen and (max-width: 768px) {
      #sidebar {
          left: -250px;
          position: fixed;
      }

      #content {
          margin-left: 0;
      }

      .sidebar-toggle {
          display: block;
      }
  }

  /* Sidebar Toggle Button */
  .sidebar-toggle {
      position: fixed;
      left: 260px;
      top: 10px;
      background: #007bff;
      color: white;
      border: none;
      padding: 8px 12px;
      cursor: pointer;
      display: none;
      z-index: 1100;
  }
</style>

<nav id="sidebar">
    <div class="sidebar-list">
        <a href="index.php?page=home" class="nav-item nav-home"><i class="fa fa-home"></i> Home</a>
        <a href="index.php?page=departments" class="nav-item nav-departments"><i class="fa fa-building"></i> Departments</a>  
         <a href="index.php?page=members" class="nav-item nav-members"><i class="fa fa-users"></i> Members</a>  
        <a href="index.php?page=view_members_agreement" class="nav-item nav-agreements"><i class="fa fa-file-signature"></i> Agreements</a>  
        <a href="index.php?page=contributions" class="nav-item nav-contributions"><i class="fa fa-money-check"></i> Contributions</a>  
        <a href="index.php?page=memberloan" class="nav-item nav-borrowers"><i class="fa fa-user-friends"></i> Loan</a>
        <a href="index.php?page=loan_repayment" class="nav-item nav-plan"><i class="fa fa-list-alt"></i> Loan Repayment</a>  
        <a href="index.php?page=view_loan" class="nav-item nav-plan"><i class="fa fa-list-alt"></i> View Loan</a>  
        <a href="index.php?page=users" class="nav-item nav-users"><i class="fa fa-users"></i> Users</a>
        <a href="ajax.php?action=logout" class="nav-item nav-logout"><i class="fa fa-lock"></i> Logout</a>
    </div>
</nav>

<!-- Sidebar Toggle Script -->
<script>
    function toggleSidebar() {
        var sidebar = document.getElementById("sidebar");
        var content = document.getElementById("content");
        if (sidebar.style.left === "0px") {
            sidebar.style.left = "-250px";
            content.style.marginLeft = "0";
        } else {
            sidebar.style.left = "0px";
            content.style.marginLeft = "250px";
        }
    }

    // Highlight Active Page
    document.querySelector('.nav-<?php echo isset($_GET["page"]) ? $_GET["page"] : "" ?>')?.classList.add('active');
</script>
