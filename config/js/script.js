function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const header = document.getElementById('main-header');
    const tombol = document.getElementById('toggle');
    const dashboard = document.getElementById('dc');

    if (!sidebar || !content || !header || !tombol) {
        console.error("❌ Elemen yang diperlukan tidak ditemukan!");
        return;
    }

    const sidebarLeft = window.getComputedStyle(sidebar).left;

    if (sidebarLeft === '-250px') {
        sidebar.style.left = '0';
        content.style.marginLeft = '250px';
        header.style.marginLeft = '250px';
        tombol.style.marginLeft = '250px';
        dashboard.style.marginLeft = '250px';
    } else {
        sidebar.style.left = '-250px';
        content.style.marginLeft = '0';
        header.style.marginLeft = '0';
        tombol.style.marginLeft = '0';
        dashboard.style.marginLeft = '0';
    }
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (window.getComputedStyle(sidebar).left === '0px') {
        toggleSidebar(); 
    }
}

$(document).ready(function(){ 
    $('a[data-page]').click(function(e) {
        e.preventDefault();
        updateBreadcrumb()
        closeSidebar();
        
        var page = $(this).data('page');
        
        if (page === 'dashboard') {
            window.history.pushState({}, '', 'dashboard.php');
        
            $('#content').fadeOut(300, function() {
                $('.dashboard-container').fadeIn(300);
            });      
        } else {
            window.history.pushState({}, '', 'dashboard.php?page=' + page);
        
            $('.dashboard-container').fadeOut(300);
        
            $('#content').fadeOut(300, function() {
                $.ajax({
                    url: page, 
                    success: function(response) {
                        $('#content').html(response).fadeIn(300); 
                    }
                });
            });
        }        

        
    });

    window.onpopstate = function() {
        var urlParams = new URLSearchParams(window.location.search);
        var page = urlParams.get('page');

        if (page) {
            $('.dashboard-container').hide();
            $('#content').show().load(page);
        } else {
            $('#content').hide();
            $('.dashboard-container').show();
        }
    };
});

function updateBreadcrumb() {
    let breadcrumbActive = document.getElementById("breadcrumb-active");

    if (!breadcrumbActive) {
        console.error("Elemen #breadcrumb-active tidak ditemukan!");
        return;
    }

    let params = new URLSearchParams(window.location.search);
    let page = params.get("page");

    let pageTitle = {
        "data/databalita.php": " / Data Balita",
        "data/datadokter.php": " / Data Dokter",
        "data/datakader.php": " / Data Kader",
        "data/datajadwalposyandu.php": " / Data Jadwal Posyandu",
        "data/datakonsultasi.php": " / Data Konsultasi",
        "data/datapemeriksaan.php": " / Data Pemeriksaan",
        "data/dataposyandu.php": " / Data Posyandu"
    };

    breadcrumbActive.textContent = pageTitle[page] || "";
}


