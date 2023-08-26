$(document).ready(function () {
    function fetchInfo() {
        $.ajax({
            url: 'https://portfolio.alalfy.com/api/info',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                console.log(data);

                $("#name").text(data["name"]);
                $("#job").text(data["job"]);
                $("#about-info").text(data["about"]);
                $("#about-details").text(data["about_details"]);
                $("#clients-count").text(data["clients_count"]);
                $("#projects-count").text(data["projects_count"]);
                $("#years-experience").text(data["years_of_experience"]);
                $("#contact-message").text(data["contact_message"]);

                $("#location").text(data["location"]);
                $("#email").text(data["email"]);
                $("#phone").text(data["phone"]);
                $("#languages").text(data["languages"]);
                $("#education").text(data["education"]);

                $("#cv-btn-1").attr('href', data["cv"]);
                $("#cv-btn-2").attr('href', data["cv"]);
                $("#facebook-btn").attr('href', data["facebook"]);
                $("#github-btn").attr('href', data["github"]);
                $("#paypal-btn").attr('href', data["paypal"]);
            },
            error: function (error) {
                console.log('Error:', error);
            }
        });
    }

    function fetchSkills() {
        $.ajax({
            url: 'https://portfolio.alalfy.com/api/skills',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                data.data.forEach(function (skill) {
                    $("#skills").append(
                        `<div class="progress-bar">
                    <p class="prog-title">${skill.name}</p>
                    <div class="progress-con">
                        <p class="prog-text">${skill.percent}%</p>
                        <div class="progress">
                            <span style="width: ${skill.percent}%"></span>
                        </div>
                    </div>
                </div>`
                    );
                });
            },
            error: function (error) {
                console.log('Error:', error);
            }
        });
    }

    function fetchProjects() {
        $.ajax({
            url: 'https://portfolio.alalfy.com/api/projects',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                console.log(data)
                data.data.forEach(function (project) {
                    $("#projects").append(
                        `<div class="portfolio-item">
                <div class="image">
                    <img src="${project.imageUrl}" alt="${project.name}">
                </div>
                <div class="hover-items">
                    <h3>${project.name}</h3>
                    <div class="icons">
                        <a href="${project.github_url}" class="icon">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="${project.demo_url}" class="icon">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="#" class="icon">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>`
                    );
                });
            },
            error: function (error) {
                console.log('Error:', error);
            }
        });
    }

    $('#contact-form').on("submit", function (e) {
        e.preventDefault();
        alert($('#contact-form').serializeArray());
    })

    $('#send-message').on("click", function (e) {
        e.preventDefault();
        if(!document.querySelector("#contact-form").checkValidity()){
            document.querySelector("#contact-form").reportValidity();
        }else{
           $("#contact-form").submit();
        }
    })

    fetchInfo();
    fetchSkills();
    fetchProjects();
});
