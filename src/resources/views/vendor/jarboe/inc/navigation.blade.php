<!-- Left panel : Navigation area -->
<!-- Note: This width of the aside area can be adjusted through LESS variables -->
<aside id="left-panel">

    @include('jarboe::inc.user_info')

    <nav>
        <!--
        NOTE: Notice the gaps after each icon usage <i></i>..
        Please note that these links work a bit different than
        traditional href="" links. See documentation for details.
        -->

        <ul>

            <li>
                <a href="{{ admin_url('dashboard') }}">
                    <i class="fa fa-lg fa-fw fa-anchor"></i>
                    <span class="menu-item-parent">Dashboard</span>
                </a>
            </li>

{{--            <li>--}}
{{--                <a href="{{ admin_url('geo/states') }}">--}}
{{--                    <i class="fa fa-lg fa-fw fa-users"></i>--}}
{{--                    <span class="menu-item-parent">Clients</span>--}}
{{--                </a>--}}
{{--            </li>--}}

{{--            <li>--}}
{{--                <a href="{{ admin_url('countries') }}">--}}
{{--                    <i class="fa fa-lg fa-fw fa-flag"></i>--}}
{{--                    <span class="menu-item-parent">Country</span>--}}
{{--                </a>--}}
{{--            </li>--}}

            <li>
                <a href="#" title="Admin Panel"><i class="fa fa-lg fa-fw fa-flag"></i> <span class="menu-item-parent">GEO</span></a>
                <ul>
                    <li>
                        <a href="{{ admin_url('geo/states') }}">
                            <span class="menu-item-parent">States</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ admin_url('geo/districts') }}">
                            <span class="menu-item-parent">Districts</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ admin_url('geo/settlements') }}">
                            <span class="menu-item-parent">Settlements</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="#" title="Admin Panel"><i class="fa fa-lg fa-fw fa-navicon"></i> <span class="menu-item-parent">Hotel</span></a>
                <ul>
                    <li>
                        <a href="{{ admin_url('hotel/settings') }}">
                            <span class="menu-item-parent">Settings</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ admin_url('hotel/criterias') }}">
                            <span class="menu-item-parent">Criterias</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ admin_url('hotel/subgroups') }}">
                            <span class="menu-item-parent">Subgroup</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ admin_url('hotel/groups') }}">
                            <span class="menu-item-parent">Groups</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#" title="Admin Panel"><i class="fa fa-lg fa-fw fa-navicon"></i> <span class="menu-item-parent">TourOperator</span></a>
                <ul>
                    <li>
                        <a href="{{ admin_url('tour-operator/settings') }}">
                            <span class="menu-item-parent">Settings</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ admin_url('tour-operator/criterias') }}">
                            <span class="menu-item-parent">Criterias</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ admin_url('tour-operator/subgroups') }}">
                            <span class="menu-item-parent">Subgroup</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ admin_url('tour-operator/groups') }}">
                            <span class="menu-item-parent">Groups</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>


    <span class="minifyme" data-action="minifyMenu">
        <i class="fa fa-arrow-circle-left hit"></i>
    </span>

</aside>
<!-- END NAVIGATION -->

@push('scripts')
    <script>
        $('#left-panel nav a').each(function() {
            let href = window.location.href;
            let index = href.indexOf("/~/");
            if (~index) {
                href = window.location.href.substring(0, index);
            }
            if (this.href.replace(/\/$/, '') == href.replace(/\/$/, '')) {
                $(this).closest('li').addClass('active');
            }
        });
    </script>
@endpush
