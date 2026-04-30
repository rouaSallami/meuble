<!-- Start We Help Section -->
<div class="we-help-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="imgs-grid">
                    <!-- Utilisation de asset() pour les images de la grille -->
                    <div class="grid grid-1"><img src="{{ asset('front/furni-1.0.0/images/img-grid-1.jpg') }}" alt="Untree.co"></div>
                    <div class="grid grid-2"><img src="{{ asset('front/furni-1.0.0/images/img-grid-2.jpg') }}" alt="Untree.co"></div>
                    <div class="grid grid-3"><img src="{{ asset('front/furni-1.0.0/images/img-grid-3.jpg') }}" alt="Untree.co"></div>
                </div>
            </div>
            <div class="col-lg-5 ps-lg-5">
                <h2 class="section-title mb-4">We Help You Make Modern Interior Design</h2>
                <p>Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique. Pellentesque habitant morbi tristique senectus et netus et malesuada</p>

                <ul class="list-unstyled custom-list my-4">
                    <li>Donec vitae odio quis nisl dapibus malesuada</li>
                    <li>Donec vitae odio quis nisl dapibus malesuada</li>
                    <li>Donec vitae odio quis nisl dapibus malesuada</li>
                    <li>Donec vitae odio quis nisl dapibus malesuada</li>
                </ul>
                <!-- Correction de la faute de frappe 'herf' en 'href' et ajout de la route -->
                <p><a href="{{ route('front.blog') }}" class="btn">Explore</a></p>
            </div>
        </div>
    </div>
</div>
<!-- End We Help Section -->