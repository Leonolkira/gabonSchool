<div class="sidebar" id="sidebar-parent">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Mon Espace Parent</span>
                </li>
                <li class="{{ (Request::segment(2) == 'dashboard') ? 'active' : ''}} ">
                    <a href="#" class="active submenu">
                        <i class="feather-grid"></i><span>Dashboard Parent</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-child"></i><span>Vue d'Ensemble Enfants</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Suivi Scolaire</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-user-graduate"></i> <span>Mes Enfants</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Profils des Enfants</a></li>
                        <li><a href="#">Classes & Emplois du Temps</a></li>
                        <li><a href="#">Professeurs</a></li>
                        <li><a href="#">Camarades de Classe</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-check-square"></i> <span>Présences</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Présences Quotidiennes</a></li>
                        <li><a href="#">Rapport Mensuel</a></li>
                        <li><a href="#">Alertes d'Absence</a></li>
                        <li><a href="#">Justifier Absences</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-star"></i> <span>Notes & Résultats</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Notes Actuelles</a></li>
                        <li><a href="#">Bulletins</a></li>
                        <li><a href="#">Évolution</a></li>
                        <li><a href="#">Comparaisons</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-clipboard-list"></i> <span>Devoirs & Examens</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Devoirs en Cours</a></li>
                        <li><a href="#">Calendrier des Devoirs</a></li>
                        <li><a href="#">Calendrier Examens</a></li>
                        <li><a href="#">Résultats d'Examens</a></li>
                    </ul>
                </li>

                <li class="menu-title">
                    <span>Communication</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-comments"></i> <span>Messages</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Messages Professeurs</a></li>
                        <li><a href="#">Administration</a></li>
                        <li><a href="#">Autres Parents</a></li>
                        <li><a href="#">Nouveau Message</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-handshake"></i> <span>Réunions</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Programmer Réunion</a></li>
                        <li><a href="#">Réunions à Venir</a></li>
                        <li><a href="#">Historique</a></li>
                        <li><a href="#">Comptes-Rendus</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-bullhorn"></i> <span>Annonces École</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-newspaper"></i> <span>Newsletters</span></a>
                </li>

                <li class="menu-title">
                    <span>Vie Scolaire</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-heart"></i> <span>Comportement</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Rapports Comportement</a></li>
                        <li><a href="#">Incidents</a></li>
                        <li><a href="#">Récompenses</a></li>
                        <li><a href="#">Sanctions</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-calendar-week"></i> <span>Activités</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Activités Extra-scolaires</a></li>
                        <li><a href="#">Sports</a></li>
                        <li><a href="#">Clubs</a></li>
                        <li><a href="#">Événements</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-bus"></i> <span>Transport Scolaire</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-utensils"></i> <span>Cantine</span></a>
                </li>

                <li class="menu-title">
                    <span>Finances</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-dollar-sign"></i> <span>Frais Scolaires</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Factures</a></li>
                        <li><a href="#">Paiements</a></li>
                        <li><a href="#">Historique</a></li>
                        <li><a href="#">Paiements en Ligne</a></li>
                    </ul>
                </li>

                <li class="menu-title">
                    <span>Mon Compte</span>
                </li>
                <li>
                    <a href="#"><i class="fas fa-user"></i> <span>Mon Profil</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-bell"></i> <span>Notifications</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-cog"></i> <span>Paramètres</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>