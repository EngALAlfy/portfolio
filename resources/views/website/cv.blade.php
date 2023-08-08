@extends('layouts.website')

@section('title')
    دكتور سي في
@endsection

@push('styles')

    @if ($rtl)
        <style>
            .skills .skillset .level-title .level-label {
                left: 0 !important;
                right: unset !important;
            }


            .info .svg-inline--fa {
                margin-right: unset !important;
                margin-left: 15px !important;
            }

            .btn .svg-inline--fa, a.btn .svg-inline--fa  {
                margin-right: unset !important;
                margin-left: 5px !important;
            }

            .header .profile-image  {
                margin-right: unset !important;
                margin-left: 30px !important;
            }

        </style>
    @endif

@endpush


@section('header')
    <!-- ******HEADER****** -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <img class="profile-image img-fluid float-start rounded-circle"
                       width="200" src="{{ url('/') . '/storage/photos/' . $cV->slug . '/' . $cV->photo }}"
                        onerror="this.src='/assets/img/user.png'" alt="profile image" />
                    <div class="profile-content">
                        <h1 class="name">{{ $cV->user_name }}</h1>
                        <h2 class="desc">{{ $cV->job_title }}</h2>
                        <ul class="social list-inline">
                            <li class="list-inline-item"><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="fab fa-github-alt"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="fab fa-stack-overflow"></i></a></li>
                            <li class="list-inline-item last-item"><a href="#"><i class="fab fa-codepen"></i></a></li>
                        </ul>
                    </div>
                    <!--//profile-->
                </div>
                <!--//col-->
                <div class="col-12 col-md-auto">
                    <div class="dark-mode-switch d-flex">
                        <div class="form-check form-switch mx-auto mx-md-0">
                            <input type="checkbox" class="form-check-input me-2" id="darkSwitch" />
                            <label class="custom-control-label" for="darkSwitch">@lang('website.dark_mode')</label>
                        </div>
                    </div>
                    <!--//dark-mode-switch-->
                    <a class="btn btn-cta-primary" href="https://themes.3rdwavemedia.com/" target="_blank"><i
                            class="fas fa-paper-plane"></i>@lang('website.contact')</a>
                </div>
                <!--//col-->
            </div>
            <!--//row-->
        </div>
        <!--//container-->
    </header>
    <!--//header-->
@endsection

@section('content')
    <div class="row">
        <div class="primary col-lg-8 col-12">
            <section class="about section">
                <div class="section-inner shadow-sm rounded">
                    <h2 class="heading">@lang('website.about')</h2>
                    <div class="content">
                        <p>{!! $cV->about !!}</p>

                    </div>
                    <!--//content-->
                </div>
                <!--//section-inner-->
            </section>
            <!--//section-->

            @if (isset($cV->projects) && count($cV->projects) > 0)
                <section class="latest section">
                    <div class="section-inner shadow-sm rounded">
                        <h2 class="heading">@lang('website.projects')</h2>
                        <div class="content">


                            @foreach ($cV->projects as $project)
                                <div class="item row">
                                    <a class="col-md-4 col-12"
                                        href="https://themes.3rdwavemedia.com/bootstrap-templates/startup/coderpro-bootstrap-4-startup-template-for-software-projects/"
                                        target="_blank">
                                        <img class="img-fluid project-image rounded shadow-sm"
                                            src="assets/images/projects/project-1.png" alt="project name" />
                                    </a>
                                    <div class="desc col-md-8 col-12">
                                        <h3 class="title"><a
                                                href="https://themes.3rdwavemedia.com/bootstrap-templates/startup/coderpro-bootstrap-4-startup-template-for-software-projects/"
                                                target="_blank">CoderPro - Boootstrap Startup Template For Software
                                                Projects</a></h3>
                                        <p class="mb-2">You can put one of your secondary projects here.
                                            Suspendisse in
                                            tellus dolor. Vivamus a tortor eu turpis pharetra consequat quis non metus.
                                            Aliquam aliquam, orci eu suscipit pellentesque, mauris dui tincidunt enim, eget
                                            iaculis ante dolor non turpis.</p>
                                        <p><a class="more-link"
                                                href="https://themes.3rdwavemedia.com/bootstrap-templates/startup/coderpro-bootstrap-4-startup-template-for-software-projects/"
                                                target="_blank"><i class="fas fa-external-link-alt"></i>Find out more</a>
                                        </p>
                                    </div>
                                    <!--//desc-->
                                </div>
                                <!--//item-->
                            @endforeach

                        </div>
                        <!--//content-->
                    </div>
                    <!--//section-inner-->
                </section>
                <!--//section-->
            @endif

            <section class="experience section">
                <div class="section-inner shadow-sm rounded">
                    <h2 class="heading">Work Experience</h2>
                    <div class="content">
                        <div class="item">
                            <h3 class="title">Co-Founder & Lead Developer - <span class="place"><a
                                        href="#">Startup
                                        Hub</a></span> <span class="year">(2020 - Present)</span></h3>
                            <p>Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem
                                ante, dapibus in, viverra quis, feugiat a, tellus. Phasellus viverra nulla ut metus
                                varius laoreet. Donec vitae sapien ut libero venenatis faucibus. Nullam quis ante.
                                Etiam sit amet orci eget eros faucibus tincidunt.</p>
                        </div>
                        <!--//item-->
                        <div class="item">
                            <h3 class="title">Software Engineer - <span class="place"><a
                                        href="#">Google</a></span>
                                <span class="year">(2019 - 2020)</span>
                            </h3>
                            <p>Vivamus a tortor eu turpis pharetra consequat quis non metus. Aliquam aliquam, orci
                                eu suscipit pellentesque, mauris dui tincidunt enim. Sed fringilla mauris sit amet
                                nibh. Donec sodales sagittis magna.</p>
                        </div>
                        <!--//item-->

                        <div class="item">
                            <h3 class="title">Software Engineer - <span class="place"><a
                                        href="#">eBay</a></span>
                                <span class="year">(2018 - 2019)</span>
                            </h3>
                            <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet
                                adipiscing sem neque sed ipsum.</p>
                        </div>
                        <!--//item-->

                    </div>
                    <!--//content-->
                </div>
                <!--//section-inner-->
            </section>
            <!--//section-->

        </div>
        <!--//primary-->


        <div class="secondary col-lg-4 col-12">
            <aside class="info aside section">
                <div class="section-inner shadow-sm rounded">
                    <h2 class="heading sr-only">@lang('website.info')</h2>
                    <div class="content">
                        <ul class="list-unstyled">
                            <li><i class="fas fa-map-marker-alt"></i><span class="sr-only">@lang('website.address')</span>{{ $cV->address }}</li>
                            <li><i class="fas fa-envelope"></i><span class="sr-only">@lang('website.email_label')</span><a href="mailto:{{ $cV->email }}">{{ $cV->email }}</a></li>
                            <li><i class="fas fa-link"></i><span class="sr-only">@lang('website.website_label')</span><a href="{{ $cV->website }}">{{ $cV->website }}</a></li>

                            <li><i class="fas fa-phone"></i><span class="sr-only">@lang('website.phone_label')</span><a href="tel:{{ $cV->phone }}">{{ $cV->phone }}</a></li>

                            <li><i class="fas fa-ring"></i><span class="">@lang('website.marraied_label')</span>{{ $cV->is_marraied ? __("website.yes") :  __("website.no") }}</li>
                            <li><i class="fas fa-car"></i><span class="">@lang('website.car_label')</span>{{ $cV->have_car  ? __("website.yes") :  __("website.no") }}</li>
                            <li><i class="fas fa-"></i><span class="">@lang('website.drive_license_label')</span>{{ $cV->have_driving_licence  ? __("website.yes") :  __("website.no") }}</li>

                        </ul>
                    </div>
                    <!--//content-->
                </div>
                <!--//section-inner-->
            </aside>
            <!--//aside-->

            <aside class="skills aside section">
                <div class="section-inner shadow-sm rounded">
                    <h2 class="heading">@lang('website.skills')</h2>
                    <div class="content">
                        <p class="intro">
                            Intro about your skills goes here. Keep the list lean and only show your primary
                            skillset. You can always provide a link to your Linkedin or Github profile so people can
                            get more info there.</p>

                        <div class="skillset">

                            <div class="item">
                                <h3 class="level-title">Python &amp; Django<span class="level-label"
                                        data-bs-toggle="tooltip" data-bs-placement="left"
                                        title="You can use the tooltip to explain more about your skill level..."><i
                                            class="fas fa-info-circle"></i>Expert</span></h3>

                                <div class="level-bar progress">
                                    <div class="progress-bar level-bar-inner" role="progressbar" style="width: 96%"
                                        aria-valuenow="96" aria-valuemin="0" aria-valuemax="96"></div>
                                </div>
                                <!--//level-bar-->
                            </div>
                            <!--//item-->

                            <div class="item">
                                <h3 class="level-title">Javascript &amp; jQuery<span class="level-label"
                                        data-bs-toggle="tooltip" data-bs-placement="left"
                                        title="You can use the tooltip to explain more about your skill level..."><i
                                            class="fas fa-info-circle"></i>Expert</span></h3>
                                <div class="level-bar progress">
                                    <div class="progress-bar level-bar-inner" role="progressbar" style="width: 94%"
                                        aria-valuenow="94" aria-valuemin="0" aria-valuemax="94"></div>
                                </div>
                                <!--//level-bar-->
                            </div>
                            <!--//item-->

                            <div class="item">
                                <h3 class="level-title">HTML5, CSS3, SASS &amp; LESS<span class="level-label"
                                        data-bs-toggle="tooltip" data-bs-placement="left"
                                        title="You can use the tooltip to explain more about your skill level..."><i
                                            class="fas fa-info-circle"></i>Expert</span></h3>
                                <div class="level-bar progress">
                                    <div class="progress-bar level-bar-inner" role="progressbar" style="width: 93%"
                                        aria-valuenow="93" aria-valuemin="0" aria-valuemax="96"></div>
                                </div>
                                <!--//level-bar-->
                            </div>
                            <!--//item-->

                            <div class="item">
                                <h3 class="level-title">Ruby on Rails<span class="level-label"
                                        data-bs-toggle="tooltip" data-placement="left"
                                        title="You can use the tooltip to explain more about your skill level..."><i
                                            class="fas fa-info-circle"></i>Pro</span></h3>
                                <div class="level-bar progress">
                                    <div class="progress-bar level-bar-inner" role="progressbar" style="width: 86%"
                                        aria-valuenow="86" aria-valuemin="0" aria-valuemax="96"></div>
                                </div>
                                <!--//level-bar-->
                            </div>
                            <!--//item-->

                            <p><a class="more-link" href="#"><i class="fas fa-external-link-alt"></i>More on
                                    GitHub</a></p>
                        </div>
                    </div>
                    <!--//content-->
                </div>
                <!--//section-inner-->
            </aside>
            <!--//section-->


            <aside class="education aside section">
                <div class="section-inner shadow-sm rounded">
                    <h2 class="heading">Education</h2>
                    <div class="content">
                        <div class="item">
                            <h3 class="title"><i class="fas fa-graduation-cap"></i> MSc Computer Science</h3>
                            <h4 class="university">University College London <span
                                    class="year">(2017-2018)</span>
                            </h4>
                        </div>
                        <!--//item-->
                        <div class="item">
                            <h3 class="title"><i class="fas fa-graduation-cap"></i> BSc Computer Science</h3>
                            <h4 class="university">University of Bristol <span
                                    class="year">(2013-2017)</span></h4>
                        </div>
                        <!--//item-->
                    </div>
                    <!--//content-->
                </div>
                <!--//section-inner-->
            </aside>
            <!--//section-->

            <aside class="languages aside section">
                <div class="section-inner shadow-sm rounded">
                    <h2 class="heading">Languages</h2>
                    <div class="content">
                        <ul class="list-unstyled">
                            <li class="item">
                                <span class="title"><strong>English:</strong></span>
                                <span class="level">Native Speaker <br class="visible-xs" /><i
                                        class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                        class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                        class="fas fa-star"></i> </span>
                            </li>
                            <!--//item-->
                            <li class="item">
                                <span class="title"><strong>Spanish:</strong></span>
                                <span class="level">Professional Proficiency <br
                                        class="visible-sm visible-xs" /><i class="fas fa-star"></i> <i
                                        class="fas fa-star"></i> <i class="fas fa-star"></i> <i
                                        class="fas fa-star-half"></i></span>
                            </li>
                            <!--//item-->
                        </ul>
                    </div>
                    <!--//content-->
                </div>
                <!--//section-inner-->
            </aside>
            <!--//section-->


        </div>
        <!--//secondary-->
    </div>
@endsection
