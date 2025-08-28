<?php
include 'inc/headersemilleros.php';
?>

<style>
        /* Solo tarjetas de YouTube */
        .youtube-card {
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
            transition: transform .25s ease, box-shadow .25s ease;


        }

        .youtube-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .22);
        }

        /* Redondeo y recorte del iframe */
        .youtube-card .video-frame {
            border-radius: 12px;
            overflow: hidden;
            /* recorta esquinas del iframe */
        }
    </style>

 <div class="container mt-5">
                <h2 class="text-center text-black">Galería de Videos</h2>
                <br><br>

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 1</h5>
                            </div>

                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>

                            <div class="card-footer text-muted ">
                                <p class="mb-0">Ejemplo video 1.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 2</h5>
                            </div>
                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0">Ejemplo video 2.</p>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 3</h5>
                            </div>
                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0">Ejemplo video 3</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 3</h5>
                            </div>
                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0">Ejemplo video 3</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 3</h5>
                            </div>
                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0">Ejemplo video 3</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 3</h5>
                            </div>
                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0">Ejemplo video 3</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4 ">
                        <div class="card h-100 border-0 youtube-card">
                            <div class="card-header text-center border-0">
                                <h5 class="mb-0">Video 3</h5>
                            </div>
                            <div class="card-body">
                                <div class="embed-responsive embed-responsive-16by9 video-frame">
                                    <iframe class="embed-responsive-item"
                                        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        frameborder="0"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <p class="mb-0">Ejemplo video 3 <i class="FA-Solid FA-camera"></i></p>
                                <i class="FA-Solid FA-camera"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'inc/footersemilleros.php'; ?>