<div class="sidebar" id="sidebar-student">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Mon Espace</span>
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
                <li>
                    <a href="#">
                        <i class="fas fa-check-circle"></i><span>Mes Présences</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Académique</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-book-open"></i> <span>Mes Cours</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Mes Matières</a></li>
                        <li><a href="#">Cours du Jour</a></li>
                        <li><a href="#">Supports de Cours</a></li>
                        <li><a href="#">Enregistrements</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-tasks"></i> <span>Devoirs</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Devoirs à Faire</a></li>
                        <li><a href="#">Devoirs Rendus</a></li>
                        <li><a href="#">Notes Reçues</a></li>
                        <li><a href="#">Calendrier des Devoirs</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-clipboard-check"></i> <span>Examens</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Calendrier Examens</a></li>
                        <li><a href="#">Mes Résultats</a></li>
                        <li><a href="#">Préparation</a></li>
                        <li><a href="#">Historique</a></li>
                    </ul>
                </li>

                <li class="menu-title">
                    <span>Notes & Performance</span>
                </li>
                <li>
                    <a href="#"><i class="fas fa-chart-line"></i> <span>Mes Notes</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-file-alt"></i> <span>Bulletins</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-trophy"></i> <span>Suivi des Progrès</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-medal"></i> <span>Mes Réalisations</span></a>
                </li>

                <li class="menu-title">
                    <span>Communication</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-envelope"></i> <span>Messages</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Messages Professeurs</a></li>
                        <li><a href="#">Messages Camarades</a></li>
                        <li><a href="#">Administration</a></li>
                        <li><a href="#">Nouveau Message</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-bullhorn"></i> <span>Annonces</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-calendar-day"></i> <span>Événements</span></a>
                </li>

                <li class="menu-title">
                    <span>Ressources</span>
                </li>
                <li>
                    <a href="#"><i class="fas fa-book"></i> <span>Bibliothèque</span></a>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-laptop"></i> <span>E-Learning</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Cours en Ligne</a></li>
                        <li><a href="#">Vidéos Éducatives</a></li>
                        <li><a href="#">Exercices Interactifs</a></li>
                        <li><a href="#">Mon Progression</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-users-study"></i> <span>Groupes d'Étude</span></a>
                </li>

                <li class="menu-title">
                    <span>Profil</span>
                </li>
                <li>
                    <a href="#"><i class="fas fa-user"></i> <span>Mon Profil</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-cog"></i> <span>Paramètres</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>