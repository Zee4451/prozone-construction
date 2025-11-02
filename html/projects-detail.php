<?php
$page_title = "Project Detail - Prozone Construction";
include '../includes/header.php';
?>

    <!--  Banner Section -->
    <section class="banner-section banner-inner-section position-relative overflow-hidden d-flex align-items-end"
      style="background-image: url(../assets/images/backgrounds/projects-detail-banner.jpg);">
      <div class="container">
        <div class="d-flex flex-column gap-4 pb-5 pb-xl-10 position-relative z-1">
          <div class="row align-items-center">
            <div class="col-xl-4">
              <div class="d-flex align-items-center gap-4" data-aos="fade-up" data-aos-delay="100"
                data-aos-duration="1000">
                <img src="../assets/images/svgs/primary-leaf.svg" alt="" class="img-fluid animate-spin">
                <p class="mb-0 text-white fs-5 text-opacity-70">A <span class="text-primary">showcase of
                    excellence</span>, innovation, and quality construction projects that define our expertise.</p>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-end gap-3" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
            <h1 class="mb-0 fs-16 text-white lh-1">Project Detail</h1>
            <a href="javascript:void(0)" class="p-1 ps-7 bg-primary rounded-pill">
              <span class="bg-white round-52 rounded-circle d-flex align-items-center justify-content-center">
                <iconify-icon icon="lucide:arrow-up-right" class="fs-8 text-dark"></iconify-icon>
              </span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!--  Project Detail Section -->
    <section class="project-detail py-5 py-lg-11 py-xl-12">
      <div class="container">
        <div class="d-flex flex-column gap-5 gap-xl-11">
          <div class="d-flex flex-column gap-8">
            <a href="projects.html" class="btn py-2 ps-3 pe-5" data-aos="fade-up" data-aos-delay="100"
              data-aos-duration="1000">
              <span class="btn-text pe-1">Back</span>
              <iconify-icon icon="lucide:arrow-up-right"
                class="btn-icon bg-white text-dark round-36 rounded-circle hstack justify-content-center fs-5 shadow-sm"></iconify-icon>
            </a>
            <div class="d-md-flex align-items-center gap-4 gap-lg-8" data-aos="fade-up" data-aos-delay="200"
              data-aos-duration="1000">
              <div class="d-flex flex-column gap-2 py-2 pe-4 pe-lg-8 border-end">
                <p class="mb-0">Scope of work</p>
                <p class="mb-0 text-dark fs-5 fw-medium">Commercial Construction, Project Management</p>
              </div>
              <div class="d-flex flex-column gap-2 py-2 pe-4 pe-lg-8 border-end">
                <p class="mb-0">Industry</p>
                <p class="mb-0 text-dark fs-5 fw-medium">Construction</p>
              </div>
              <!-- <div class="d-flex flex-column gap-2 py-2 pe-4 pe-lg-8 border-end">
                <p class="mb-0">Project Value</p>
                <p class="mb-0 text-dark fs-5 fw-medium">$2.5M</p>
              </div> -->
              <div class="d-flex flex-column gap-2 py-2">
                <p class="mb-0">Website</p>
                <p class="mb-0 text-dark fs-5 fw-medium">www.prozoneconstructions.com</p>
              </div>
            </div>
          </div>
          <div class="row gap-4 gap-lg-0">
            <div class="col-lg-4">
              <h2 class="fs-13 mb-0" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">Description
              </h2>
            </div>
            <div class="col-lg-8">
              <div data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                <p class="fs-5 mb-6">
                  Prozone Construction stands as a premier construction company specializing in commercial and residential projects. Our commitment to excellence, innovative building techniques, and sustainable construction practices sets us apart in the industry.
                </p>
                <h4>1. Commercial Excellence</h4>
                <p class="fs-5 mb-6">
                  Prozone Construction delivers comprehensive commercial construction services, from office buildings to retail spaces. We focus on creating functional, aesthetically pleasing structures that meet our clients' specific business needs while adhering to the highest quality standards and safety protocols.
                </p>
                <h4>2. Sustainable Building Practices</h4>
                <p class="fs-5 mb-0">
                  Our construction approach emphasizes environmental responsibility and energy efficiency. We integrate green building materials, advanced construction technologies, and sustainable design principles to create structures that are both environmentally conscious and cost-effective for long-term operation.
                </p>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12 mb-7" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
              <img src="../assets/images/portfolio/portfolio-img-4.jpg" alt="construction project" class="w-100 object-fit-cover">
            </div>
            <div class="col-lg-6 mb-7" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
              <img src="../assets/images/portfolio/portfolio-img-2.jpg" alt="construction site" class="w-100 object-fit-cover">
            </div>
            <div class="col-lg-6 mb-7" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
              <img src="../assets/images/portfolio/portfolio-img-3.jpg" alt="completed building" class="w-100 object-fit-cover">
            </div>
          </div>
        </div>
      </div>
    </section>

  <?php
include '../includes/footer.php';
?>
</body>

</html>