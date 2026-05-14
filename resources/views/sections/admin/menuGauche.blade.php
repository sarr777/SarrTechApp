<div id="sidebar" class="sidebar">
    <div data-scrollbar="true" data-height="100%">
        <ul class="nav">
            <li class="nav-profile">
                <a href="javascript:;" data-toggle="nav-profile">
                    <div class="cover with-shadow"></div>
                    <div class="image">
                        <img src="{{ asset(Auth::user()->photo1 ?? Auth::user()->photo2 ?? 'templates/templateAdmin/assets/img/user/user-13.jpg') }}" alt="Photo utilisateur" />
                    </div>

                    <div class="info">
                        <b class="caret pull-right"></b>

                        {{ Auth::user()->nom }}

                        <small>
                            {{ Auth::user()->poste ?? 'Développeur Front end' }}
                        </small>
                    </div>
                </a>
            </li>
            <li>
                <ul class="nav nav-profile">
                    <li><a href="javascript:;"><i class="fa fa-cog"></i> Settings</a></li>
                    <li><a href="javascript:;"><i class="fa fa-pencil-alt"></i> Send Feedback</a></li>
                    <li><a href="javascript:;"><i class="fa fa-question-circle"></i> Helps</a></li>
                </ul>
            </li>
        </ul>

        <ul class="nav"><li class="nav-header">Navigation</li>

            <!-- Mes Utilisateurs -->
            <li class="has-sub">
                <a href="{{ route('users.liste')}}">
                    <i class="fa fa-user"></i>
                    <span>Mes Utilisateurs</span>
                </a>
            </li>

            <!-- Mes ServiceRea -->
            <li class="has-sub">
                <a href="{{ route('serviceReas.liste')}}">
                    <i class="fa fa-clipboard"></i>
                    <span>Mes Service/Réalisation</span>
                </a>
            </li>

            <!-- Mon Apropos -->
            <li class="has-sub">
                <a href="{{ route('apropos.liste')}}">
                    <i class="fa fa-info-circle"></i>
                    <span>Mon Apropos</span>
                </a>
            </li>

            <!-- Mes Newsletters -->
            <li class="has-sub">
                <a href="{{ route('newsletters.liste')}}">
                    <i class="fa fa-envelope"></i>
                    <span>Mes Newsletters</span>
                </a>
            </li>

            <!-- Mes Contacts -->
            <li class="has-sub">
                <a href="{{ route('contacts.liste')}}">
                    <i class="fa fa-phone"></i>
                    <span>Mes Contacts</span>
                </a>
            </li>

            <!-- Déconnexion -->
            <li class="mt-2 has-sub">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a class="ml-3 text-gray-500" href="{{ route('logout')}}" onclick="event.preventDefault();
                    this.closest('form').submit();">
                        <i class="fa fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </form>
            </li>
        </ul>
    </div>
</div>
<div class="sidebar-bg"></div>
