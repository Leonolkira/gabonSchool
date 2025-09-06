<div class="sidebar" id="sidebar-teacher">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Tableau de Bord</span>
                </li>
                <li class="{{ (Request::segment(2) == 'dashboard') ? 'active' : ''}} ">
                    <a href="#" class="active submenu">
                        <i class="feather-grid"></i><span>Mon Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-calendar-alt"></i><span>Mon Emploi du Temps</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Mes Classes</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-users"></i> <span>Mes Étudiants</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Liste de mes Étudiants</a></li>
                        <li><a href="#">Prendre les Présences</a></li>
                        <li><a href="#">Saisir les Notes</a></li>
                        <li><a href="#">Comportement</a></li>
                        <li><a href="#">Suivi des Progrès</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-chalkboard"></i> <span>Mes Cours</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Planification des Cours</a></li>
                        <li><a href="#">Créer un Cours</a></li>
                        <li><a href="#">Matériel Pédagogique</a></li>
                        <li><a href="#">Ressources</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-tasks"></i> <span>Devoirs & Projets</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Mes Devoirs</a></li>
                        <li><a href="#">Créer un Devoir</a></li>
                        <li><a href="#">Corrections</a></li>
                        <li><a href="#">Projets de Classe</a></li>
                    </ul>
                </li>

                <li class="menu-title">
                    <span>Évaluations</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-clipboard-list"></i> <span>Examens</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Mes Examens</a></li>
                        <li><a href="#">Créer un Examen</a></li>
                        <li><a href="#">Corriger</a></li>
                        <li><a href="#">Résultats</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-chart-line"></i> <span>Évaluations</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Évaluation Continue</a></li>
                        <li><a href="#">Bulletins</a></li>
                        <li><a href="#">Analyse des Résultats</a></li>
                        <li><a href="#">Commentaires</a></li>
                    </ul>
                </li>

                <li class="menu-title">
                    <span>Communication</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-comments"></i> <span>Messages</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Messages Parents</a></li>
                        <li><a href="#">Messages Étudiants</a></li>
                        <li><a href="#">Messages Collègues</a></li>
                        <li><a href="#">Administration</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-handshake"></i> <span>Réunions Parents</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-bullhorn"></i> <span>Annonces</span></a>
                </li>

                <li class="menu-title">
                    <span>Outils</span>
                </li>
                <li>
                    <a href="#"><i class="fas fa-book"></i> <span>Bibliothèque</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-calendar"></i> <span>Calendrier</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-file-alt"></i> <span>Mes Rapports</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-user"></i> <span>Mon Profil</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>