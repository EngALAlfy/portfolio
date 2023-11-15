const APIs = [
    'https://alalfy.com/api/info',
    'https://alalfy.com/api/skills',
    'https://alalfy.com/api/projects',
];

$(document).ready(function () {

    async function fetchData() {
        showLoader();
        try {
            let [{data: info}, {data: skills}, {data: projects}] = await Promise.all(APIs.map(value => axios.get(value)));
            handleInfoData(info);
            handleSkillsData(skills);
            handleProjectsData(projects);
        } catch (e) {
            console.log(e);
        }
        hideLoader();
    }

    async function sendMessage() {
        showLoader();
        let result = await axios.post('https://alalfy.com/api/contacts', document.querySelector("#contact-form") , {
            headers: {
                'Content-Type': 'application/json'
            }
        });
        hideLoader();
        if (result.data === true) {
            Swal.fire(
                'Good job!',
                'You have send message successfully',
                'success'
            );
            $('#contact-form')[0].reset();
        }
    }

    $('#contact-form').on("submit", function (e) {
        e.preventDefault();
        let message = sendMessage();
    })

    $('#send-message').on("click", function (e) {
        e.preventDefault();
        if (!document.querySelector("#contact-form").checkValidity()) {
            document.querySelector("#contact-form").reportValidity();
        } else {
            $("#contact-form").submit();
        }
    })

    const promise = fetchData();
});

function handleInfoData(data) {
    document.title = data["site_name"];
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
    $("#linkedin-btn").attr('href', data["linkedin"]);
}

function handleSkillsData(data) {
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
}

function handleProjectsData(data) {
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
                        <a href="project-details.html?project=${project.slug}" class="icon">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="${project.demo_url}" class="icon">
                            <i class="fa fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div>`
        );
    });
}

// Create the loader element
var $loader = $('<div id="loading-overlay"><div class="loader"></div></div>');

// Show the loader
function showLoader() {
    $("body").append($loader);
    $loader.fadeIn();
}

// Hide the loader
function hideLoader() {
    $loader.fadeOut(function () {
        $loader.remove(); // Remove the loader element after fading out
    });
}
