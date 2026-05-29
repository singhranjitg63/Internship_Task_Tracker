<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Intern Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Inter',sans-serif;
            background:#f5f7fb;
            overflow-x:hidden;
            color:#0f172a;
        }

        /* ======================
           SIDEBAR
        =======================*/

        .sidebar{
            width:260px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#fff;
            border-right:1px solid #e5e7eb;
            z-index:1050;
            overflow-y:auto;
        }

        .logo{
            height:92px;
            display:flex;
            align-items:center;
            gap:14px;
            padding:0 24px;
            border-bottom:1px solid #eef2f7;
        }

        .logo-box{
            width:52px;
            height:52px;
            border-radius:14px;
            background:#2563eb;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:26px;
        }

        .logo h4{
            font-size:18px;
            font-weight:700;
            margin:0;
            line-height:1.3;
        }

        .sidebar-menu{
            padding:24px 0;
        }

        .sidebar-menu a{
            display:flex;
            align-items:center;
            gap:16px;
            padding:16px 28px;
            text-decoration:none;
            color:#1e293b;
            font-size:17px;
            font-weight:500;
            transition:0.3s;
            position:relative;
        }

        .sidebar-menu a i{
            font-size:24px;
        }

        .sidebar-menu a:hover{
            background:#f8fbff;
        }

        .sidebar-menu a.active{
            background:#eef4ff;
            color:#2563eb;
            font-weight:600;
        }

        .sidebar-menu a.active::before{
            content:'';
            position:absolute;
            left:0;
            top:0;
            width:5px;
            height:100%;
            background:#2563eb;
            border-radius:0 6px 6px 0;
        }

        /* ======================
           TOPBAR
        =======================*/

        .topbar{
            height:82px;
            background:#fff;
            border-bottom:1px solid #e5e7eb;
            position:fixed;
            left:260px;
            right:0;
            top:0;
            z-index:1000;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 32px;
        }

        .search-box{
            position:relative;
            width:420px;
        }

        .search-box input{
            width:100%;
            height:52px;
            border:1px solid #dbe2ea;
            border-radius:14px;
            padding-left:50px;
            padding-right:70px;
            font-size:15px;
            outline:none;
        }

        .search-box i{
            position:absolute;
            left:18px;
            top:15px;
            font-size:20px;
            color:#64748b;
        }

        .shortcut{
            position:absolute;
            right:14px;
            top:12px;
            border:1px solid #dbe2ea;
            background:#f8fafc;
            border-radius:8px;
            padding:4px 8px;
            font-size:13px;
            color:#64748b;
            font-weight:600;
        }

        .top-right{
            display:flex;
            align-items:center;
            gap:28px;
        }

        .notification{
            position:relative;
            font-size:28px;
            color:#0f172a;
        }

        .notification .badge{
            position:absolute;
            top:-6px;
            right:-8px;
            width:22px;
            height:22px;
            border-radius:50%;
            background:#ef4444;
            color:#fff;
            font-size:11px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
        }

        .profile{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .avatar{
            width:46px;
            height:46px;
            border-radius:50%;
            background:#4f46e5;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
            font-size:17px;
        }

        .profile h6{
            margin:0;
            font-size:17px;
            font-weight:600;
        }

        .logout-btn{
            height:48px;
            border-radius:12px;
            padding:0 22px;
            border:2px solid #2563eb;
            color:#2563eb;
            font-weight:600;
            background:#fff;
        }

        /* ======================
           MAIN CONTENT
        =======================*/

        .main-content{
            margin-left:260px;
            padding:120px 32px 40px;
        }

        .page-header{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            margin-bottom:26px;
            gap:20px;
        }

        .page-title{
            font-size:56px;
            font-weight:800;
            line-height:1.1;
            margin-bottom:10px;
            color:#0f172a;
        }

        .page-subtitle{
            font-size:20px;
            color:#64748b;
            margin:0;
        }

        .back-btn{
            height:54px;
            padding:0 24px;
            border-radius:14px;
            border:1px solid #dbe2ea;
            background:#fff;
            font-weight:600;
            font-size:16px;
            color:#0f172a;
        }

        /* ======================
           CARDS
        =======================*/

        .custom-card{
            background:#fff;
            border-radius:22px;
            border:1px solid #e9eef5;
            box-shadow:0 6px 20px rgba(15,23,42,0.04);
        }

        .form-card{
            padding:30px;
        }

        .card-title-wrap{
            display:flex;
            align-items:center;
            gap:16px;
            margin-bottom:28px;
        }

        .card-icon{
            width:58px;
            height:58px;
            border-radius:50%;
            background:#eef4ff;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#2563eb;
            font-size:28px;
        }

        .card-title{
            font-size:20px;
            font-weight:700;
            margin:0;
        }

        /* ======================
           FORM
        =======================*/

        .form-label{
            font-size:17px;
            font-weight:600;
            margin-bottom:12px;
        }

        .required{
            color:#ef4444;
        }

        .form-control,
        .form-select{
            height:58px;
            border-radius:14px;
            border:1.5px solid #f87171;
            padding:0 18px;
            font-size:15px;
            box-shadow:none !important;
        }

        .form-control::placeholder{
            color:#94a3b8;
        }

        .invalid-feedback{
            display:block;
            color:#ef4444;
            font-size:15px;
            margin-top:10px;
            font-weight:500;
        }

        .date-input{
            position:relative;
        }

        .date-input i{
            position:absolute;
            right:18px;
            top:18px;
            color:#64748b;
            font-size:20px;
        }

        .form-divider{
            border-top:1px solid #edf2f7;
            margin:32px 0 24px;
        }

        .save-btn{
            height:56px;
            padding:0 30px;
            border:none;
            background:#2563eb;
            color:#fff;
            border-radius:14px;
            font-size:17px;
            font-weight:600;
        }

        .cancel-btn{
            height:56px;
            padding:0 30px;
            border:none;
            background:#f1f5f9;
            color:#0f172a;
            border-radius:14px;
            font-size:17px;
            font-weight:600;
        }

        /* ======================
           NOTES CARD
        =======================*/

        .notes-card{
            padding:30px;
        }

        .notes-title{
            display:flex;
            align-items:center;
            gap:14px;
            margin-bottom:24px;
        }

        .notes-title .icon{
            width:50px;
            height:50px;
            border-radius:50%;
            background:#2563eb;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
        }

        .notes-title h5{
            margin:0;
            font-size:20px;
            font-weight:700;
        }

        .notes-divider{
            border-top:1px solid #edf2f7;
            margin-bottom:28px;
        }

        .note-item{
            display:flex;
            align-items:flex-start;
            gap:16px;
            margin-bottom:30px;
        }

        .note-dot{
            width:8px;
            height:8px;
            border-radius:50%;
            background:#2563eb;
            margin-top:10px;
        }

        .note-icon{
            width:54px;
            height:54px;
            border-radius:50%;
            border:1px solid #edf2f7;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
            color:#2563eb;
            background:#fff;
        }

        .note-text{
            font-size:17px;
            color:#475569;
            line-height:1.6;
            margin-top:5px;
        }

        /* ======================
           RESPONSIVE
        =======================*/

        @media(max-width:1199px){

            .page-title{
                font-size:42px;
            }

            .search-box{
                width:320px;
            }
        }

        @media(max-width:991px){

            .sidebar{
                transform:translateX(-100%);
                transition:0.3s;
            }

            .sidebar.show{
                transform:translateX(0);
            }

            .topbar{
                left:0;
                padding:0 20px;
            }

            .main-content{
                margin-left:0;
                padding:110px 20px 30px;
            }

            .search-box{
                display:none;
            }

            .notes-card{
                margin-top:24px;
            }
        }

        @media(max-width:768px){

            .page-header{
                flex-direction:column;
                align-items:flex-start;
            }

            .page-title{
                font-size:36px;
            }

            .page-subtitle{
                font-size:16px;
            }

            .top-right{
                gap:16px;
            }

            .profile h6{
                display:none;
            }

            .logout-btn{
                padding:0 14px;
                font-size:14px;
            }

            .form-card,
            .notes-card{
                padding:22px;
            }

            .save-btn,
            .cancel-btn{
                width:100%;
            }

            .button-group{
                flex-direction:column;
            }
        }

    </style>
</head>
<body>

<!-- ======================
     SIDEBAR
======================= -->

<div class="sidebar" id="sidebar">

    <div class="logo">

        <div class="logo-box">
            <i class="bi bi-calendar-check"></i>
        </div>

        <h4>
            Internship Task Tracker
        </h4>

    </div>

    <div class="sidebar-menu">

        <a href="#">
            <i class="bi bi-house-door"></i>
            Dashboard
        </a>

        <a href="#" class="active">
            <i class="bi bi-people"></i>
            Interns
        </a>

        <a href="#">
            <i class="bi bi-list-task"></i>
            Tasks
        </a>

        <a href="#">
            <i class="bi bi-file-earmark-arrow-up"></i>
            Submissions
        </a>

        <a href="#">
            <i class="bi bi-star"></i>
            Reviews
        </a>

        <a href="#">
            <i class="bi bi-bar-chart"></i>
            Reports
        </a>

        <a href="#">
            <i class="bi bi-person"></i>
            Profile
        </a>

    </div>

</div>

<!-- ======================
     TOPBAR
======================= -->

<div class="topbar">

    <div class="d-flex align-items-center gap-3">

        <button class="btn d-lg-none p-0 border-0"
            onclick="toggleSidebar()">

            <i class="bi bi-list fs-1"></i>

        </button>

        <div class="search-box">

            <i class="bi bi-search"></i>

            <input type="text"
                placeholder="Search anything...">

            <div class="shortcut">
                ⌘ K
            </div>

        </div>

    </div>

    <div class="top-right">

        <div class="notification">

            <i class="bi bi-bell"></i>

            <div class="badge">
                3
            </div>

        </div>

        <div class="profile">

            <div class="avatar">
                TL
            </div>

            <h6>Team Lead</h6>

            <i class="bi bi-chevron-down"></i>

        </div>

        <button class="logout-btn">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
        </button>

    </div>

</div>

<!-- ======================
     MAIN CONTENT
======================= -->

<div class="main-content">

    <!-- Header -->

    <div class="page-header">

        <div>

            <h1 class="page-title">
                Add Intern
            </h1>

            <p class="page-subtitle">
                Create a new intern account and profile
            </p>

        </div>

        <button class="back-btn">

            <i class="bi bi-arrow-left me-2"></i>

            Back to Interns

        </button>

    </div>

    <!-- Content Row -->

    <div class="row g-4">

        <!-- Left Form -->

        <div class="col-xl-9">

            <div class="custom-card form-card">

                <!-- Card Header -->

                <div class="card-title-wrap">

                    <div class="card-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <h4 class="card-title">
                        Intern Information
                    </h4>

                </div>

                <!-- Form -->

                <form>

                    <div class="row g-4">

                        <!-- Name -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Name <span class="required">*</span>
                            </label>

                            <input type="text"
                                class="form-control"
                                placeholder="e.g. John Doe">

                            <div class="invalid-feedback">
                                Name is required.
                            </div>

                        </div>

                        <!-- Email -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Email <span class="required">*</span>
                            </label>

                            <input type="email"
                                class="form-control"
                                placeholder="e.g. john.doe@example.com">

                            <div class="invalid-feedback">
                                Email must be a valid and unique email address.
                            </div>

                        </div>

                        <!-- Phone -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Phone <span class="required">*</span>
                            </label>

                            <input type="text"
                                class="form-control"
                                placeholder="e.g. +1 987 654 3210">

                            <div class="invalid-feedback">
                                Phone is required.
                            </div>

                        </div>

                        <!-- Joining Date -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Joining Date <span class="required">*</span>
                            </label>

                            <div class="date-input">

                                <input type="text"
                                    class="form-control"
                                    placeholder="e.g. 2025-05-20">

                                <i class="bi bi-calendar"></i>

                            </div>

                            <div class="invalid-feedback">
                                Joining date is required.
                            </div>

                        </div>

                        <!-- Status -->

                        <div class="col-12">

                            <label class="form-label">
                                Status <span class="required">*</span>
                            </label>

                            <select class="form-select">
                                <option>Select status</option>
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>

                            <div class="invalid-feedback">
                                Status is required.
                            </div>

                        </div>

                    </div>

                    <div class="form-divider"></div>

                    <!-- Buttons -->

                    <div class="d-flex justify-content-end gap-3 button-group">

                        <button type="submit"
                            class="save-btn">

                            <i class="bi bi-floppy me-2"></i>

                            Save Intern

                        </button>

                        <button type="button"
                            class="cancel-btn">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- Right Notes -->

        <div class="col-xl-3">

            <div class="custom-card notes-card">

                <div class="notes-title">

                    <div class="icon">
                        <i class="bi bi-info-lg"></i>
                    </div>

                    <h5>Form Notes</h5>

                </div>

                <div class="notes-divider"></div>

                <!-- Note -->

                <div class="note-item">

                    <div class="note-dot"></div>

                    <div class="note-icon">
                        <i class="bi bi-person-check"></i>
                    </div>

                    <div class="note-text">
                        Only active interns can receive tasks.
                    </div>

                </div>

                <!-- Note -->

                <div class="note-item">

                    <div class="note-dot"></div>

                    <div class="note-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>

                    <div class="note-text">
                        All required fields must be completed.
                    </div>

                </div>

                <!-- Note -->

                <div class="note-item mb-0">

                    <div class="note-dot"></div>

                    <div class="note-icon">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <div class="note-text">
                        Email must be unique and not already in use.
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    function toggleSidebar(){
        document.getElementById('sidebar').classList.toggle('show');
    }

</script>

</body>
</html>