<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Main</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="la la-dashboard"></i> <span> Dashboard</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">

                        <li><a href="{{ route('admin.preskool.dashboard') }}">Admin Dashboard</a></li>
                    </ul>
                </li>
                
                <li class="submenu">
                    <a href="#"><i class="la la-graduation-cap"></i> <span> Ecole du gabon</span> <span
                            class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a href="{{ route('dashbaord.list') }}">Liste des écoles</a></li>
                        <li><a href="{{ route('admin.create') }}">Ajouter une école</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
 
<!-- 
Sidebar HTML Structure
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                
                <li class="menu-title">
                    <span>Main</span>
                </li>
                
               
                <li class="submenu">
                    <a href="#">
                        <i class="la la-dashboard"></i> 
                        <span>Dashboard</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('admin.preskool.dashboard') }}">Admin Dashboard</a></li>
                        <li><a href="#">User Dashboard</a></li>
                        <li><a href="#">Analytics</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="#">
                        <i class="la la-graduation-cap"></i> 
                        <span>Ecole du gabon</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="#">Liste des écoles</a></li>
                        <li><a href="#">Ajouter une école</a></li>
                        <li><a href="#">Modifier une école</a></li>
                        <li><a href="#">Paramètres école</a></li>
                    </ul>
                </li>

                
                <li class="submenu">
                    <a href="#">
                        <i class="la la-users"></i> 
                        <span>Gestion Utilisateurs</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="#">Liste des utilisateurs</a></li>
                        <li><a href="#">Ajouter un utilisateur</a></li>
                        <li><a href="#">Gestion des rôles</a></li>
                        <li><a href="#">Permissions</a></li>
                    </ul>
                </li>

                
                <li class="submenu">
                    <a href="#">
                        <i class="la la-book"></i> 
                        <span>Gestion des Classes</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="#">Liste des classes</a></li>
                        <li><a href="#">Créer une classe</a></li>
                        <li><a href="#">Emploi du temps</a></li>
                        <li class="submenu">
                            <a href="#">
                                <span>Matières</span> 
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="#">Liste des matières</a></li>
                                <li><a href="#">Ajouter matière</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                
                <li class="menu-title">
                    <span>Configuration</span>
                </li>

                
                <li>
                    <a href="#">
                        <i class="la la-cog"></i> 
                        <span>Paramètres généraux</span>
                    </a>
                </li>

               
                <li class="submenu">
                    <a href="#">
                        <i class="la la-chart-bar"></i> 
                        <span>Rapports</span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="#">Rapport élèves</a></li>
                        <li><a href="#">Rapport présence</a></li>
                        <li><a href="#">Rapport notes</a></li>
                        <li><a href="#">Rapport financier</a></li>
                    </ul>
                </li>

               
                <li class="menu-title">
                    <span>Outils</span>
                </li>

                
                <li>
                    <a href="#" class="noti-dot">
                        <i class="la la-bell"></i> 
                        <span>Notifications</span>
                        <span class="badge badge-pill">5</span>
                    </a>
                </li>

                
                <li>
                    <a href="#">
                        <i class="la la-question-circle"></i> 
                        <span>Support</span>
                    </a>
                </li>

                
                <li>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="la la-power-off"></i> 
                        <span>Déconnexion</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>


<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>


<button id="mobile_btn" class="mobile_btn" type="button">
    <i class="fa fa-bars"></i>
</button> -->