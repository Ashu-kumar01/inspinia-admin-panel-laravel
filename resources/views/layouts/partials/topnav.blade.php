<header class="topnav">
    <nav class="navbar navbar-expand-lg">
        <nav class="container-fluid">
            <div class="collapse navbar-collapse" id="topnav-menu">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle drop-arrow-none" href="#" id="topnav-main" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="menu-icon"><i class="ti ti-dashboard fs-xl"></i></span>
                            <span class="menu-text" data-lang="main">Main</span>
                            <div class="menu-arrow"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-main">
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-dashboards" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="dashboards">Dashboards</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-dashboards">
                                    <a href="{{ route('dashboard-ecommerce') }}" class="dropdown-item"><span data-lang="dashboard-ecommerce">Ecommerce</span></a>
                                    <a href="{{ route('dashboard-analytics') }}" class="dropdown-item"><span data-lang="dashboard-analytics">Analytics</span></a>
                                    <a href="{{ route('home') }}" class="dropdown-item"><span data-lang="dashboard-projects">Projects</span></a>
                                </div>
                            </div>
                            <a href="{{ route('landing') }}" class="dropdown-item"><span data-lang="landing">Landing</span></a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle drop-arrow-none" href="#" id="topnav-apps" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="menu-icon"><i class="ti ti-apps fs-xl"></i></span>
                            <span class="menu-text" data-lang="apps">Apps</span>
                            <div class="menu-arrow"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-apps">
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-ecommerce" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="ecommerce">Ecommerce</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-ecommerce">
                                    <a href="{{ route('apps-ecommerce-marketplace') }}" class="dropdown-item"><span data-lang="apps-ecommerce-marketplace">Marketplace</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-products" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="products">Products</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-products">
                                            <a href="{{ route('apps-ecommerce-products') }}" class="dropdown-item"><span data-lang="apps-ecommerce-products">Products</span></a>
                                            <a href="{{ route('apps-ecommerce-products-grid') }}" class="dropdown-item"><span data-lang="apps-ecommerce-products-grid">Products Grid</span></a>
                                            <a href="{{ route('apps-ecommerce-product-details') }}" class="dropdown-item"><span data-lang="apps-ecommerce-product-details">Product Details</span></a>
                                            <a href="{{ route('apps-ecommerce-product-add') }}" class="dropdown-item"><span data-lang="apps-ecommerce-product-add">Add Product</span></a>
                                        </div>
                                    </div>
                                    <a href="{{ route('apps-ecommerce-categories') }}" class="dropdown-item"><span data-lang="apps-ecommerce-categories">Categories</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-orders" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="orders">Orders</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-orders">
                                            <a href="{{ route('apps-ecommerce-orders') }}" class="dropdown-item"><span data-lang="apps-ecommerce-orders">Orders</span></a>
                                            <a href="{{ route('apps-ecommerce-order-details') }}" class="dropdown-item"><span data-lang="apps-ecommerce-order-details">Order Details</span></a>
                                            <a href="{{ route('apps-ecommerce-order-add') }}" class="dropdown-item"><span data-lang="apps-ecommerce-order-add">Add/Edit Order</span></a>
                                        </div>
                                    </div>
                                    <a href="{{ route('apps-ecommerce-customers') }}" class="dropdown-item"><span data-lang="apps-ecommerce-customers">Customers</span></a>
                                    <a href="{{ route('apps-ecommerce-cart') }}" class="dropdown-item"><span data-lang="apps-ecommerce-cart">Cart</span></a>
                                    <a href="{{ route('apps-ecommerce-checkout') }}" class="dropdown-item"><span data-lang="apps-ecommerce-checkout">Checkout</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-sellers" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="sellers">Sellers</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-sellers">
                                            <a href="{{ route('apps-ecommerce-sellers') }}" class="dropdown-item"><span data-lang="apps-ecommerce-sellers">Sellers</span></a>
                                            <a href="{{ route('apps-ecommerce-seller-details') }}" class="dropdown-item"><span data-lang="apps-ecommerce-seller-details">Sellers Details</span></a>
                                        </div>
                                    </div>
                                    <a href="{{ route('apps-ecommerce-refunds') }}" class="dropdown-item"><span data-lang="apps-ecommerce-refunds">Refunds</span></a>
                                    <a href="{{ route('apps-ecommerce-reviews') }}" class="dropdown-item"><span data-lang="apps-ecommerce-reviews">Reviews</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-inventory" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="inventory">Inventory</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-inventory">
                                            <a href="{{ route('apps-ecommerce-warehouse') }}" class="dropdown-item"><span data-lang="apps-ecommerce-warehouse">Warehouse</span></a>
                                            <a href="{{ route('apps-ecommerce-product-stocks') }}" class="dropdown-item"><span data-lang="apps-ecommerce-product-stocks">Product Stocks</span></a>
                                            <a href="{{ route('apps-ecommerce-purchased-orders') }}" class="dropdown-item"><span data-lang="apps-ecommerce-purchased-orders">Purchased Orders</span></a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-reports" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="reports">Reports</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-reports">
                                            <a href="{{ route('apps-ecommerce-product-views') }}" class="dropdown-item"><span data-lang="apps-ecommerce-product-views">Product Views</span></a>
                                            <a href="{{ route('apps-ecommerce-sales') }}" class="dropdown-item"><span data-lang="apps-ecommerce-sales">Sales</span></a>
                                        </div>
                                    </div>
                                    <a href="{{ route('apps-ecommerce-attributes') }}" class="dropdown-item"><span data-lang="apps-ecommerce-attributes">Attributes</span></a>
                                    <a href="{{ route('apps-ecommerce-settings') }}" class="dropdown-item"><span data-lang="apps-ecommerce-settings">Settings</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-email" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="email">Email</span><span class="badge bg-danger text-white">New</span>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-email">
                                    <a href="{{ route('apps-email-inbox') }}" class="dropdown-item"><span data-lang="apps-email-inbox">Inbox</span></a>
                                    <a href="{{ route('apps-email-details') }}" class="dropdown-item"><span data-lang="apps-email-details">Details</span></a>
                                    <a href="{{ route('apps-email-compose') }}" class="dropdown-item"><span data-lang="apps-email-compose">Compose</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-users" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="users">Users</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-users">
                                    <a href="{{ route('apps-users-contacts') }}" class="dropdown-item"><span data-lang="apps-users-contacts">Contacts</span></a>
                                    <a href="{{ route('apps-users-roles') }}" class="dropdown-item"><span data-lang="apps-users-roles">Roles</span></a>
                                    <a href="{{ route('apps-users-role-details') }}" class="dropdown-item"><span data-lang="apps-users-role-details">Role Details</span></a>
                                    <a href="{{ route('apps-users-permissions') }}" class="dropdown-item"><span data-lang="apps-users-permissions">Permissions</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-projects" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="projects">Projects</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-projects">
                                    <a href="{{ route('apps-projects-grid') }}" class="dropdown-item"><span data-lang="apps-projects-grid">My Projects</span></a>
                                    <a href="{{ route('apps-projects-list') }}" class="dropdown-item"><span data-lang="apps-projects-list">Projects List</span></a>
                                    <a href="{{ route('apps-projects-details') }}" class="dropdown-item"><span data-lang="apps-projects-details">View Project</span></a>
                                    <a href="{{ route('apps-projects-kanban') }}" class="dropdown-item"><span data-lang="apps-projects-kanban">Kanban Board</span></a>
                                    <a href="{{ route('apps-projects-team-board') }}" class="dropdown-item"><span data-lang="apps-projects-team-board">Team Board</span></a>
                                    <a href="{{ route('apps-projects-activity') }}" class="dropdown-item"><span data-lang="apps-projects-activity">Activity Steam</span></a>
                                </div>
                            </div>
                            <a href="{{ route('apps-file-manager') }}" class="dropdown-item"><span data-lang="apps-file-manager">File Manager</span></a>
                            <a href="{{ route('apps-chat') }}" class="dropdown-item"><span data-lang="apps-chat">Chat</span></a>
                            <a href="{{ route('apps-calendar') }}" class="dropdown-item"><span data-lang="apps-calendar">Calendar</span></a>
                            <a href="{{ route('apps-social-feed') }}" class="dropdown-item"><span data-lang="apps-social-feed">Social Feed</span></a>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-invoice" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="invoice">Invoice</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-invoice">
                                    <a href="{{ route('apps-invoice-list') }}" class="dropdown-item"><span data-lang="apps-invoice-list">Invoices</span></a>
                                    <a href="{{ route('apps-invoice-details') }}" class="dropdown-item"><span data-lang="apps-invoice-details">Single Invoice</span></a>
                                    <a href="{{ route('apps-invoice-create') }}" class="dropdown-item"><span data-lang="apps-invoice-create">New Invoice</span></a>
                                </div>
                            </div>
                            <a href="{{ route('apps-companies') }}" class="dropdown-item"><span data-lang="apps-companies">Companies</span></a>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-more-apps" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="more-apps">More Apps</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-more-apps">
                                    <a href="{{ route('apps-clients') }}" class="dropdown-item"><span data-lang="apps-clients">Clients</span></a>
                                    <a href="{{ route('apps-outlook') }}" class="dropdown-item"><span data-lang="apps-outlook">Outlook View</span></a>
                                    <a href="{{ route('apps-vote-list') }}" class="dropdown-item"><span data-lang="apps-vote-list">Vote List</span></a>
                                    <a href="{{ route('apps-issue-tracker') }}" class="dropdown-item"><span data-lang="apps-issue-tracker">Issue Tracker</span></a>
                                    <a href="{{ route('apps-api-keys') }}" class="dropdown-item"><span data-lang="apps-api-keys">API Keys</span></a>
                                    <a href="{{ route('apps-manage') }}" class="dropdown-item"><span data-lang="apps-manage">Manage Apps</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-blog" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="blog">Blog</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-blog">
                                            <a href="{{ route('apps-blog-list') }}" class="dropdown-item"><span data-lang="apps-blog-list">Blog List</span></a>
                                            <a href="{{ route('apps-blog-grid') }}" class="dropdown-item"><span data-lang="apps-blog-grid">Blog Grid</span></a>
                                            <a href="{{ route('apps-blog-article') }}" class="dropdown-item"><span data-lang="apps-blog-article">Article</span></a>
                                            <a href="{{ route('apps-blog-add') }}" class="dropdown-item"><span data-lang="apps-blog-add">Add Article</span></a>
                                        </div>
                                    </div>
                                    <a href="{{ route('apps-pin-board') }}" class="dropdown-item"><span data-lang="apps-pin-board">Pin Board</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-forum" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="forum">Forum</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-forum">
                                            <a href="{{ route('apps-forum-view') }}" class="dropdown-item"><span data-lang="apps-forum-view">Forum View</span></a>
                                            <a href="{{ route('apps-forum-post') }}" class="dropdown-item"><span data-lang="apps-forum-post">Forum Post</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle drop-arrow-none" href="#" id="topnav-custom-pages" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="menu-icon"><i class="ti ti-files fs-xl"></i></span>
                            <span class="menu-text" data-lang="custom-pages">Custom Pages</span>
                            <div class="menu-arrow"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-custom-pages">
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-pages" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="pages">Pages</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-pages">
                                    <a href="{{ route('pages-profile') }}" class="dropdown-item"><span data-lang="pages-profile">Profile</span></a>
                                    <a href="{{ route('pages-account-settings') }}" class="dropdown-item"><span data-lang="pages-account-settings">Account Settings</span></a>
                                    <a href="{{ route('pages-faq') }}" class="dropdown-item"><span data-lang="pages-faq">FAQ</span></a>
                                    <a href="{{ route('pages-pricing') }}" class="dropdown-item"><span data-lang="pages-pricing">Pricing</span></a>
                                    <a href="{{ route('pages-empty') }}" class="dropdown-item"><span data-lang="pages-empty">Empty Page</span></a>
                                    <a href="{{ route('pages-timeline') }}" class="dropdown-item"><span data-lang="pages-timeline">Timeline</span></a>
                                    <a href="{{ route('pages-gallery') }}" class="dropdown-item"><span data-lang="pages-gallery">Gallery</span></a>
                                    <a href="{{ route('pages-sitemap') }}" class="dropdown-item"><span data-lang="pages-sitemap">Sitemap</span></a>
                                    <a href="{{ route('pages-search-results') }}" class="dropdown-item"><span data-lang="pages-search-results">Search Results</span></a>
                                    <a href="{{ route('pages-coming-soon') }}" class="dropdown-item"><span data-lang="pages-coming-soon">Coming Soon</span></a>
                                    <a href="{{ route('pages-privacy-policy') }}" class="dropdown-item"><span data-lang="pages-privacy-policy">Privacy Policy</span></a>
                                    <a href="{{ route('pages-terms-conditions') }}" class="dropdown-item"><span data-lang="pages-terms-conditions">Terms &amp; Conditions</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-plugins" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="plugins">Plugins</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-plugins">
                                    <a href="{{ route('plugins-sortable') }}" class="dropdown-item"><span data-lang="plugins-sortable">Sortable List</span></a>
                                    <a href="{{ route('plugins-text-diff') }}" class="dropdown-item"><span data-lang="plugins-text-diff">Text Diff</span></a>
                                    <a href="{{ route('plugins-pdf-viewer') }}" class="dropdown-item"><span data-lang="plugins-pdf-viewer">PDF Viewer</span></a>
                                    <a href="{{ route('plugins-i18') }}" class="dropdown-item"><span data-lang="plugins-i18">i18 Support</span></a>
                                    <a href="{{ route('plugins-sweet-alerts') }}" class="dropdown-item"><span data-lang="plugins-sweet-alerts">Sweet Alerts</span></a>
                                    <a href="{{ route('plugins-idle-timer') }}" class="dropdown-item"><span data-lang="plugins-idle-timer">Idle Timer</span></a>
                                    <a href="{{ route('plugins-pass-meter') }}" class="dropdown-item"><span data-lang="plugins-pass-meter">Password Meter</span></a>
                                    <a href="{{ route('plugins-live-favicon') }}" class="dropdown-item"><span data-lang="plugins-live-favicon">Live Favicon</span></a>
                                    <a href="{{ route('plugins-clipboard') }}" class="dropdown-item"><span data-lang="plugins-clipboard">Clipboard</span></a>
                                    <a href="{{ route('plugins-tree-view') }}" class="dropdown-item"><span data-lang="plugins-tree-view">Tree View</span></a>
                                    <a href="{{ route('plugins-loading-buttons') }}" class="dropdown-item"><span data-lang="plugins-loading-buttons">Loading Buttons</span></a>
                                    <a href="{{ route('plugins-masonry') }}" class="dropdown-item"><span data-lang="plugins-masonry">Masonry</span></a>
                                    <a href="{{ route('plugins-tour') }}" class="dropdown-item"><span data-lang="plugins-tour">Tour</span></a>
                                    <a href="{{ route('plugins-animation') }}" class="dropdown-item"><span data-lang="plugins-animation">Animation</span></a>
                                    <a href="{{ route('plugins-video-player') }}" class="dropdown-item"><span data-lang="plugins-video-player">Video Player</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-authentication" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="authentication">Authentication</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-authentication">
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-auth-basic" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="auth-basic">Basic</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-auth-basic">
                                            <a href="{{ route('auth-sign-in') }}" class="dropdown-item"><span data-lang="auth-sign-in">Sign In</span></a>
                                            <a href="{{ route('auth-sign-up') }}" class="dropdown-item"><span data-lang="auth-sign-up">Sign Up</span></a>
                                            <a href="{{ route('auth-reset-pass') }}" class="dropdown-item"><span data-lang="auth-reset-pass">Reset Password</span></a>
                                            <a href="{{ route('auth-new-pass') }}" class="dropdown-item"><span data-lang="auth-new-pass">New Password</span></a>
                                            <a href="{{ route('auth-two-factor') }}" class="dropdown-item"><span data-lang="auth-two-factor">Two Factor</span></a>
                                            <a href="{{ route('auth-lock-screen') }}" class="dropdown-item"><span data-lang="auth-lock-screen">Lock Screen</span></a>
                                            <a href="{{ route('auth-success-mail') }}" class="dropdown-item"><span data-lang="auth-success-mail">Success Mail</span></a>
                                            <a href="{{ route('auth-login-pin') }}" class="dropdown-item"><span data-lang="auth-login-pin">Login with PIN</span></a>
                                            <a href="{{ route('auth-delete-account') }}" class="dropdown-item"><span data-lang="auth-delete-account">Delete Account</span></a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-auth-card" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="auth-card">Card</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-auth-card">
                                            <a href="{{ route('auth-card-sign-in') }}" class="dropdown-item"><span data-lang="auth-card-sign-in">Sign In</span></a>
                                            <a href="{{ route('auth-card-sign-up') }}" class="dropdown-item"><span data-lang="auth-card-sign-up">Sign Up</span></a>
                                            <a href="{{ route('auth-card-reset-pass') }}" class="dropdown-item"><span data-lang="auth-card-reset-pass">Reset Password</span></a>
                                            <a href="{{ route('auth-card-new-pass') }}" class="dropdown-item"><span data-lang="auth-card-new-pass">New Password</span></a>
                                            <a href="{{ route('auth-card-two-factor') }}" class="dropdown-item"><span data-lang="auth-card-two-factor">Two Factor</span></a>
                                            <a href="{{ route('auth-card-lock-screen') }}" class="dropdown-item"><span data-lang="auth-card-lock-screen">Lock Screen</span></a>
                                            <a href="{{ route('auth-card-success-mail') }}" class="dropdown-item"><span data-lang="auth-card-success-mail">Success Mail</span></a>
                                            <a href="{{ route('auth-card-login-pin') }}" class="dropdown-item"><span data-lang="auth-card-login-pin">Login with PIN</span></a>
                                            <a href="{{ route('auth-card-delete-account') }}" class="dropdown-item"><span data-lang="auth-card-delete-account">Delete Account</span></a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-auth-split" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="auth-split">Split</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="topnav-submenu-auth-split">
                                            <a href="{{ route('auth-split-sign-in') }}" class="dropdown-item"><span data-lang="auth-split-sign-in">Sign In</span></a>
                                            <a href="{{ route('auth-split-sign-up') }}" class="dropdown-item"><span data-lang="auth-split-sign-up">Sign Up</span></a>
                                            <a href="{{ route('auth-split-reset-pass') }}" class="dropdown-item"><span data-lang="auth-split-reset-pass">Reset Password</span></a>
                                            <a href="{{ route('auth-split-new-pass') }}" class="dropdown-item"><span data-lang="auth-split-new-pass">New Password</span></a>
                                            <a href="{{ route('auth-split-two-factor') }}" class="dropdown-item"><span data-lang="auth-split-two-factor">Two Factor</span></a>
                                            <a href="{{ route('auth-split-lock-screen') }}" class="dropdown-item"><span data-lang="auth-split-lock-screen">Lock Screen</span></a>
                                            <a href="{{ route('auth-split-success-mail') }}" class="dropdown-item"><span data-lang="auth-split-success-mail">Success Mail</span></a>
                                            <a href="{{ route('auth-split-login-pin') }}" class="dropdown-item"><span data-lang="auth-split-login-pin">Login with PIN</span></a>
                                            <a href="{{ route('auth-split-delete-account') }}" class="dropdown-item"><span data-lang="auth-split-delete-account">Delete Account</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-error-pages" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="error-pages">Error Pages</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-error-pages">
                                    <a href="{{ route('error-400') }}" class="dropdown-item"><span data-lang="error-400">400 Bad Request</span></a>
                                    <a href="{{ route('error-401') }}" class="dropdown-item"><span data-lang="error-401">401 Unauthorized</span></a>
                                    <a href="{{ route('error-403') }}" class="dropdown-item"><span data-lang="error-403">403 Forbidden</span></a>
                                    <a href="{{ route('error-404') }}" class="dropdown-item"><span data-lang="error-404">404 Not Found</span></a>
                                    <a href="{{ route('error-408') }}" class="dropdown-item"><span data-lang="error-408">408 Request Timeout</span></a>
                                    <a href="{{ route('error-500') }}" class="dropdown-item"><span data-lang="error-500">500 Internal Server</span></a>
                                    <a href="{{ route('error-maintenance') }}" class="dropdown-item"><span data-lang="error-maintenance">Maintenance</span></a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle drop-arrow-none" href="#" id="topnav-layouts" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="menu-icon"><i class="ti ti-table-column fs-xl"></i></span>
                            <span class="menu-text" data-lang="layouts">Layouts</span>
                            <div class="menu-arrow"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-layouts">
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-layout-options" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="layout-options">Layout Options</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-layout-options">
                                    <a href="{{ route('layouts-scrollable') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-scrollable">Scrollable</span></a>
                                    <a href="{{ route('layouts-compact') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-compact">Compact</span></a>
                                    <a href="{{ route('layouts-boxed') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-boxed">Boxed</span></a>
                                    <a href="{{ route('layouts-horizontal') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-horizontal">Horizontal</span></a>
                                    <a href="{{ route('layouts-preloader') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-preloader">Preloader</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-sidebars" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="sidebars">Sidebars</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-sidebars">
                                    <a href="{{ route('layouts-sidebar-light') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-light">Light Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-gradient') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-gradient">Gradient Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-gray') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-gray">Gray Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-image') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-image">Image Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-compact') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-compact">Compact Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-on-hover') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-on-hover">On Hover Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-on-hover-active') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-on-hover-active">On Hover Active</span></a>
                                    <a href="{{ route('layouts-sidebar-offcanvas') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-offcanvas">Offcanvas Menu</span></a>
                                    <a href="{{ route('layouts-sidebar-no-icons') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-no-icons">No Icons with Lines</span></a>
                                    <a href="{{ route('layouts-sidebar-with-lines') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-sidebar-with-lines">Sidebar with Lines</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-topbar" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="topbar">Topbar</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-topbar">
                                    <a href="{{ route('layouts-topbar-dark') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-topbar-dark">Dark Topbar</span></a>
                                    <a href="{{ route('layouts-topbar-gray') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-topbar-gray">Gray Topbar</span></a>
                                    <a href="{{ route('layouts-topbar-gradient') }}" class="dropdown-item" target="_blank"><span data-lang="layouts-topbar-gradient">Gradient Topbar</span></a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle drop-arrow-none" href="#" id="topnav-components" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="menu-icon"><i class="ti ti-components fs-xl"></i></span>
                            <span class="menu-text" data-lang="components">Components</span>
                            <div class="menu-arrow"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-components">
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-base-ui" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="base-ui">Base UI</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-base-ui">
                                    <a href="{{ route('ui-accordions') }}" class="dropdown-item"><span data-lang="ui-accordions">Accordions</span></a>
                                    <a href="{{ route('ui-alerts') }}" class="dropdown-item"><span data-lang="ui-alerts">Alerts</span></a>
                                    <a href="{{ route('ui-images') }}" class="dropdown-item"><span data-lang="ui-images">Images</span></a>
                                    <a href="{{ route('ui-badges') }}" class="dropdown-item"><span data-lang="ui-badges">Badges</span></a>
                                    <a href="{{ route('ui-breadcrumb') }}" class="dropdown-item"><span data-lang="ui-breadcrumb">Breadcrumb</span></a>
                                    <a href="{{ route('ui-buttons') }}" class="dropdown-item"><span data-lang="ui-buttons">Buttons</span></a>
                                    <a href="{{ route('ui-cards') }}" class="dropdown-item"><span data-lang="ui-cards">Cards</span></a>
                                    <a href="{{ route('ui-carousel') }}" class="dropdown-item"><span data-lang="ui-carousel">Carousel</span></a>
                                    <a href="{{ route('ui-collapse') }}" class="dropdown-item"><span data-lang="ui-collapse">Collapse</span></a>
                                    <a href="{{ route('ui-colors') }}" class="dropdown-item"><span data-lang="ui-colors">Colors</span></a>
                                    <a href="{{ route('ui-dropdowns') }}" class="dropdown-item"><span data-lang="ui-dropdowns">Dropdowns</span></a>
                                    <a href="{{ route('ui-videos') }}" class="dropdown-item"><span data-lang="ui-videos">Videos</span></a>
                                    <a href="{{ route('ui-grid') }}" class="dropdown-item"><span data-lang="ui-grid">Grid Options</span></a>
                                    <a href="{{ route('ui-links') }}" class="dropdown-item"><span data-lang="ui-links">Links</span></a>
                                    <a href="{{ route('ui-list-group') }}" class="dropdown-item"><span data-lang="ui-list-group">List Group</span></a>
                                    <a href="{{ route('ui-modals') }}" class="dropdown-item"><span data-lang="ui-modals">Modals</span></a>
                                    <a href="{{ route('ui-notifications') }}" class="dropdown-item"><span data-lang="ui-notifications">Notifications</span></a>
                                    <a href="{{ route('ui-offcanvas') }}" class="dropdown-item"><span data-lang="ui-offcanvas">Offcanvas</span></a>
                                    <a href="{{ route('ui-placeholders') }}" class="dropdown-item"><span data-lang="ui-placeholders">Placeholders</span></a>
                                    <a href="{{ route('ui-pagination') }}" class="dropdown-item"><span data-lang="ui-pagination">Pagination</span></a>
                                    <a href="{{ route('ui-popovers') }}" class="dropdown-item"><span data-lang="ui-popovers">Popovers</span></a>
                                    <a href="{{ route('ui-progress') }}" class="dropdown-item"><span data-lang="ui-progress">Progress</span></a>
                                    <a href="{{ route('ui-scrollspy') }}" class="dropdown-item"><span data-lang="ui-scrollspy">Scrollspy</span></a>
                                    <a href="{{ route('ui-spinners') }}" class="dropdown-item"><span data-lang="ui-spinners">Spinners</span></a>
                                    <a href="{{ route('ui-tabs') }}" class="dropdown-item"><span data-lang="ui-tabs">Tabs</span></a>
                                    <a href="{{ route('ui-tooltips') }}" class="dropdown-item"><span data-lang="ui-tooltips">Tooltips</span></a>
                                    <a href="{{ route('ui-typography') }}" class="dropdown-item"><span data-lang="ui-typography">Typography</span></a>
                                    <a href="{{ route('ui-utilities') }}" class="dropdown-item"><span data-lang="ui-utilities">Utilities</span></a>
                                </div>
                            </div>
                            <a href="{{ route('widgets') }}" class="dropdown-item"><span data-lang="widgets">Widgets</span></a>
                            <a href="{{ route('metrics') }}" class="dropdown-item"><span data-lang="metrics">Metrics</span></a>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-charts" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="charts">Charts</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-charts">
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-apex-charts" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="apex-charts">Apex Charts</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-apex-charts">
                                            <a href="{{ route('charts-apex-area') }}" class="dropdown-item"><span data-lang="charts-apex-area">Area</span></a>
                                            <a href="{{ route('charts-apex-bar') }}" class="dropdown-item"><span data-lang="charts-apex-bar">Bar</span></a>
                                            <a href="{{ route('charts-apex-bubble') }}" class="dropdown-item"><span data-lang="charts-apex-bubble">Bubble</span></a>
                                            <a href="{{ route('charts-apex-candlestick') }}" class="dropdown-item"><span data-lang="charts-apex-candlestick">Candlestick</span></a>
                                            <a href="{{ route('charts-apex-column') }}" class="dropdown-item"><span data-lang="charts-apex-column">Column</span></a>
                                            <a href="{{ route('charts-apex-heatmap') }}" class="dropdown-item"><span data-lang="charts-apex-heatmap">Heatmap</span></a>
                                            <a href="{{ route('charts-apex-line') }}" class="dropdown-item"><span data-lang="charts-apex-line">Line</span></a>
                                            <a href="{{ route('charts-apex-mixed') }}" class="dropdown-item"><span data-lang="charts-apex-mixed">Mixed</span></a>
                                            <a href="{{ route('charts-apex-timeline') }}" class="dropdown-item"><span data-lang="charts-apex-timeline">Timeline</span></a>
                                            <a href="{{ route('charts-apex-boxplot') }}" class="dropdown-item"><span data-lang="charts-apex-boxplot">Boxplot</span></a>
                                            <a href="{{ route('charts-apex-treemap') }}" class="dropdown-item"><span data-lang="charts-apex-treemap">Treemap</span></a>
                                            <a href="{{ route('charts-apex-pie') }}" class="dropdown-item"><span data-lang="charts-apex-pie">Pie</span></a>
                                            <a href="{{ route('charts-apex-radar') }}" class="dropdown-item"><span data-lang="charts-apex-radar">Radar</span></a>
                                            <a href="{{ route('charts-apex-radialbar') }}" class="dropdown-item"><span data-lang="charts-apex-radialbar">RadialBar</span></a>
                                            <a href="{{ route('charts-apex-scatter') }}" class="dropdown-item"><span data-lang="charts-apex-scatter">Scatter</span></a>
                                            <a href="{{ route('charts-apex-polar-area') }}" class="dropdown-item"><span data-lang="charts-apex-polar-area">Polar Area</span></a>
                                            <a href="{{ route('charts-apex-sparklines') }}" class="dropdown-item"><span data-lang="charts-apex-sparklines">Sparklines</span></a>
                                            <a href="{{ route('charts-apex-range') }}" class="dropdown-item"><span data-lang="charts-apex-range">Range</span></a>
                                            <a href="{{ route('charts-apex-funnel') }}" class="dropdown-item"><span data-lang="charts-apex-funnel">Funnel</span></a>
                                            <a href="{{ route('charts-apex-slope') }}" class="dropdown-item"><span data-lang="charts-apex-slope">Slope</span></a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-echarts" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="echarts">Echarts</span>
                                            <div class="menu-arrow"></div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-echarts">
                                            <a href="{{ route('charts-echart-line') }}" class="dropdown-item"><span data-lang="charts-echart-line">Line</span></a>
                                            <a href="{{ route('charts-echart-bar') }}" class="dropdown-item"><span data-lang="charts-echart-bar">Bar</span></a>
                                            <a href="{{ route('charts-echart-pie') }}" class="dropdown-item"><span data-lang="charts-echart-pie">Pie</span></a>
                                            <a href="{{ route('charts-echart-scatter') }}" class="dropdown-item"><span data-lang="charts-echart-scatter">Scatter</span></a>
                                            <a href="{{ route('charts-echart-geo-map') }}" class="dropdown-item"><span data-lang="charts-echart-geo-map">GEO Map</span></a>
                                            <a href="{{ route('charts-echart-gauge') }}" class="dropdown-item"><span data-lang="charts-echart-gauge">Gauge</span></a>
                                            <a href="{{ route('charts-echart-candlestick') }}" class="dropdown-item"><span data-lang="charts-echart-candlestick">Candlestick</span></a>
                                            <a href="{{ route('charts-echart-area') }}" class="dropdown-item"><span data-lang="charts-echart-area">Area</span></a>
                                            <a href="{{ route('charts-echart-radar') }}" class="dropdown-item"><span data-lang="charts-echart-radar">Radar</span></a>
                                            <a href="{{ route('charts-echart-heatmap') }}" class="dropdown-item"><span data-lang="charts-echart-heatmap">Heatmap</span></a>
                                            <a href="{{ route('charts-echart-other') }}" class="dropdown-item"><span data-lang="charts-echart-other">Other</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-forms" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="forms">Forms</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-forms">
                                    <a href="{{ route('form-elements') }}" class="dropdown-item"><span data-lang="form-elements">Basic Elements</span></a>
                                    <a href="{{ route('form-pickers') }}" class="dropdown-item"><span data-lang="form-pickers">Pickers</span></a>
                                    <a href="{{ route('form-select') }}" class="dropdown-item"><span data-lang="form-select">Select</span></a>
                                    <a href="{{ route('form-validation') }}" class="dropdown-item"><span data-lang="form-validation">Validation</span></a>
                                    <a href="{{ route('form-wizard') }}" class="dropdown-item"><span data-lang="form-wizard">Wizard</span></a>
                                    <a href="{{ route('form-fileuploads') }}" class="dropdown-item"><span data-lang="form-fileuploads">File Uploads</span></a>
                                    <a href="{{ route('form-text-editors') }}" class="dropdown-item"><span data-lang="form-text-editors">Text Editors</span></a>
                                    <a href="{{ route('form-range-slider') }}" class="dropdown-item"><span data-lang="form-range-slider">Range Slider</span></a>
                                    <a href="{{ route('form-layout') }}" class="dropdown-item"><span data-lang="form-layout">Layouts</span></a>
                                    <a href="{{ route('form-other-plugin') }}" class="dropdown-item"><span data-lang="form-other-plugin">Other Plugins</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-tables" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="tables">Tables</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-tables">
                                    <a href="{{ route('tables-static') }}" class="dropdown-item"><span data-lang="tables-static">Static Tables</span></a>
                                    <a href="{{ route('tables-custom') }}" class="dropdown-item"><span data-lang="tables-custom">Custom Tables</span></a>
                                    <div class="dropdown">
                                        <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-datatables" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span data-lang="datatables">DataTables</span><span class="badge bg-success text-white">15</span>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-columns" aria-labelledby="topnav-submenu-datatables">
                                            <a href="{{ route('tables-datatables-basic') }}" class="dropdown-item"><span data-lang="tables-datatables-basic">Basic</span></a>
                                            <a href="{{ route('tables-datatables-export-data') }}" class="dropdown-item"><span data-lang="tables-datatables-export-data">Export Data</span></a>
                                            <a href="{{ route('tables-datatables-select') }}" class="dropdown-item"><span data-lang="tables-datatables-select">Select</span></a>
                                            <a href="{{ route('tables-datatables-ajax') }}" class="dropdown-item"><span data-lang="tables-datatables-ajax">Ajax</span></a>
                                            <a href="{{ route('tables-datatables-javascript') }}" class="dropdown-item"><span data-lang="tables-datatables-javascript">Javascript Source</span></a>
                                            <a href="{{ route('tables-datatables-rendering') }}" class="dropdown-item"><span data-lang="tables-datatables-rendering">Data Rendering</span></a>
                                            <a href="{{ route('tables-datatables-scroll') }}" class="dropdown-item"><span data-lang="tables-datatables-scroll">Scroll</span></a>
                                            <a href="{{ route('tables-datatables-fixed-columns') }}" class="dropdown-item"><span data-lang="tables-datatables-fixed-columns">Fixed Columns</span></a>
                                            <a href="{{ route('tables-datatables-fixed-header') }}" class="dropdown-item"><span data-lang="tables-datatables-fixed-header">Fixed Header</span></a>
                                            <a href="{{ route('tables-datatables-columns') }}" class="dropdown-item"><span data-lang="tables-datatables-columns">Show &amp; Hide Column</span></a>
                                            <a href="{{ route('tables-datatables-child-rows') }}" class="dropdown-item"><span data-lang="tables-datatables-child-rows">Child Rows</span></a>
                                            <a href="{{ route('tables-datatables-column-searching') }}" class="dropdown-item"><span data-lang="tables-datatables-column-searching">Column Searching</span></a>
                                            <a href="{{ route('tables-datatables-range-search') }}" class="dropdown-item"><span data-lang="tables-datatables-range-search">Range Search</span></a>
                                            <a href="{{ route('tables-datatables-rows-add') }}" class="dropdown-item"><span data-lang="tables-datatables-rows-add">Add Rows</span></a>
                                            <a href="{{ route('tables-datatables-checkbox-select') }}" class="dropdown-item"><span data-lang="tables-datatables-checkbox-select">Checkbox Select</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-icons" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="icons">Icons</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-icons">
                                    <a href="{{ route('icons-tabler') }}" class="dropdown-item"><span data-lang="icons-tabler">Tabler</span></a>
                                    <a href="{{ route('icons-lucide') }}" class="dropdown-item"><span data-lang="icons-lucide">Lucide</span></a>
                                    <a href="{{ route('icons-flags') }}" class="dropdown-item"><span data-lang="icons-flags">Flags</span></a>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a class="dropdown-item dropdown-toggle drop-arrow-none" href="#" id="topnav-submenu-maps" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span data-lang="maps">Maps</span>
                                    <div class="menu-arrow"></div>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="topnav-submenu-maps">
                                    <a href="{{ route('maps-google') }}" class="dropdown-item"><span data-lang="maps-google">Google Maps</span></a>
                                    <a href="{{ route('maps-vector') }}" class="dropdown-item"><span data-lang="maps-vector">Vector Maps</span></a>
                                    <a href="{{ route('maps-leaflet') }}" class="dropdown-item"><span data-lang="maps-leaflet">Leaflet Maps</span></a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </nav>
</header>
<!-- Horizontal Menu End -->


            <!-- ============================================================== -->
            <!-- Start Main Content -->
            <!-- ============================================================== -->
