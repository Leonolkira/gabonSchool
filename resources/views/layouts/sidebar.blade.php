<!-- ============================================================================ -->
<div class="sidebar" id="sidebar-school-admin">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>Tableau de Bord</span>
                </li>
                <li class="{{ (Request::segment(2) == 'dashboard') ? 'active' : ''}} ">
                    <a href="#" class="active submenu">
                        <i class="feather-grid"></i><span>Dashboard École</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-chart-bar"></i><span>Statistiques</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Gestion des Utilisateurs</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-graduation-cap"></i> <span>Étudiants</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('schooladmin.students.list') }}">Liste des Étudiants</a></li>
                        <li><a href="{{ route('schooladmin.students.create') }}">Ajouter Étudiant</a></li>
                        <li><a href="#">Admissions</a></li>
                        <li><a href="#">Transferts</a></li>
                        <li><a href="#">Présences</a></li>
                        <li><a href="#">Comportement</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-chalkboard-teacher"></i> <span>Enseignants</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Liste des Enseignants</a></li>
                        <li><a href="#">Ajouter Enseignant</a></li>
                        <li><a href="#">Emploi du Temps</a></li>
                        <li><a href="#">Évaluations</a></li>
                        <li><a href="#">Salaires</a></li>
                        <li><a href="#">Performance</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-users-cog"></i> <span>Personnel</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Liste du Personnel</a></li>
                        <li><a href="#">Ajouter Personnel</a></li>
                        <li><a href="#">Gestion des Rôles</a></li>
                        <li><a href="#">Présences Personnel</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-user-friends"></i> <span>Parents</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Liste des Parents</a></li>
                        <li><a href="#">Communications</a></li>
                        <li><a href="#">Réunions Parents</a></li>
                        <li><a href="#">Commentaires</a></li>
                    </ul>
                </li>

                <li class="menu-title">
                    <span>Académique</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-layer-group"></i> <span>Classes</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Gestion des Classes</a></li>
                        <li><a href="#">Créer Classe</a></li>
                        <li><a href="#">Affectations</a></li>
                        <li><a href="#">Capacités</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-book-reader"></i> <span>Matières</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Liste des Matières</a></li>
                        <li><a href="#">Ajouter Matière</a></li>
                        <li><a href="#">Programme</a></li>
                        <li><a href="#">Ressources</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-clipboard-list"></i> <span>Examens</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Calendrier Examens</a></li>
                        <li><a href="#">Créer Examen</a></li>
                        <li><a href="#">Résultats</a></li>
                        <li><a href="#">Rapports</a></li>
                        <li><a href="#">Analyses</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-table"></i> <span>Emploi du Temps</span></a>
                </li>

                <li class="menu-title">
                    <span>Administration</span>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-money-bill-wave"></i> <span>Finances</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Frais Scolaires</a></li>
                        <li><a href="#">Collectes</a></li>
                        <li><a href="#">Dépenses</a></li>
                        <li><a href="#">Budget</a></li>
                        <li><a href="#">Rapports Financiers</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#"><i class="fas fa-building"></i> <span>Infrastructures</span> <span
                            class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="#">Salles de Classe</a></li>
                        <li><a href="#">Laboratoires</a></li>
                        <li><a href="#">Bibliothèque</a></li>
                        <li><a href="#">Maintenance</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fas fa-bullhorn"></i> <span>Communications</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-calendar-day"></i> <span>Événements</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-file-alt"></i> <span>Rapports</span></a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-cog"></i> <span>Paramètres École</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>