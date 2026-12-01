
<?php
/**
 * Plantilla principal de Mapping San Bartolomé.
 */

get_header();

$monumento = get_page_by_path('monumento-al-campesino');
$casa = get_page_by_path('casa-mayor-guerra');
?>

<main class="mapping-home">

    <section class="mapping-hero">
        <div class="mapping-hero-content">
            <span class="mapping-eyebrow">LANZAROTE · ISLAS CANARIAS</span>

            <h1>Descubre<br>San Bartolomé</h1>

            <p>
                Historia, cultura y tradición en el corazón
                de Lanzarote.
            </p>

            <a href="#lugares" class="mapping-button">
                Explorar lugares
            </a>
        </div>

        <div class="mapping-hero-bottom">
            <span>UN LUGAR CON HISTORIA</span>
            <span>29° · LANZAROTE</span>
        </div>
    </section>

    <section class="mapping-intro">
        <span class="mapping-eyebrow">EL CORAZÓN DE LANZAROTE</span>

        <h2>Un municipio por descubrir</h2>

        <p>
            San Bartolomé conserva la esencia de la arquitectura
            tradicional lanzaroteña y un patrimonio cultural
            que merece ser conocido.
        </p>
    </section>

    <section class="mapping-places" id="lugares">
        <div class="mapping-section-heading">
            <div>
                <span class="mapping-eyebrow">PATRIMONIO Y CULTURA</span>
                <h2>Lugares destacados</h2>
            </div>
            <span class="mapping-counter">01 — 02</span>
        </div>

        <div class="mapping-place-grid">

            <article class="mapping-place-card">
                <div class="mapping-place-number">01</div>

                <div class="mapping-place-content">
                    <span>ARQUITECTURA Y TRADICIÓN</span>
                    <h3>Monumento al Campesino</h3>

                    <p>
                        Un homenaje a la cultura agrícola y a las
                        personas que dieron forma al paisaje de Lanzarote.
                    </p>

                    <?php if ($monumento) : ?>
                        <a href="<?php echo esc_url(get_permalink($monumento)); ?>">
                            Descubrir lugar →
                        </a>
                    <?php endif; ?>
                </div>
            </article>

            <article class="mapping-place-card">
                <div class="mapping-place-number">02</div>

                <div class="mapping-place-content">
                    <span>HISTORIA Y PATRIMONIO</span>
                    <h3>Casa Mayor Guerra</h3>

                    <p>
                        Un espacio histórico que permite acercarse
                        al patrimonio arquitectónico del municipio.
                    </p>

                    <?php if ($casa) : ?>
                        <a href="<?php echo esc_url(get_permalink($casa)); ?>">
                            Descubrir lugar →
                        </a>
                    <?php endif; ?>
                </div>
            </article>

        </div>
    </section>

    <section class="mapping-map-section">
        <span class="mapping-eyebrow">ORIENTA TU VISITA</span>
        <h2>Explora San Bartolomé</h2>
        <p>
            Próximamente podrás localizar los principales puntos
            de interés turístico en nuestro mapa interactivo.
        </p>
        <div id="mapping-map">
            Mapa interactivo en preparación
        </div>
    </section>

</main>

<?php get_footer(); ?>
