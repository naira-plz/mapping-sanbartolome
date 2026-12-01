
<?php
/**
 * Plantilla de páginas turísticas.
 */

get_header();

$slug = get_post_field('post_name', get_the_ID());

$lugares = array(
    'monumento-al-campesino' => array(
        'categoria' => 'CULTURA Y TRADICIÓN',
        'descripcion' => 'Un homenaje a los campesinos de Lanzarote y a la cultura agrícola que ha marcado la historia de la isla.',
        'latitud' => 29.015981,
        'longitud' => -13.615523
    ),
    'casa-mayor-guerra' => array(
        'categoria' => 'HISTORIA Y PATRIMONIO',
        'descripcion' => 'Descubre uno de los edificios históricos más representativos de San Bartolomé y conoce su legado patrimonial.',
        'latitud' => 28.99801,
        'longitud' => -13.61867
    )
);

$datos = isset($lugares[$slug]) ? $lugares[$slug] : null;
?>

<main class="mapping-detail">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <section class="mapping-detail-hero">

            <div class="mapping-detail-content">

                <?php if ($datos) : ?>
                    <span class="mapping-eyebrow">
                        <?php echo esc_html($datos['categoria']); ?>
                    </span>
                <?php endif; ?>

                <h1><?php the_title(); ?></h1>

                <?php if ($datos) : ?>
                    <p><?php echo esc_html($datos['descripcion']); ?></p>
                <?php endif; ?>

            </div>

        </section>

        <section class="mapping-detail-description">

            <span class="mapping-eyebrow">CONOCE EL LUGAR</span>

            <h2>Historia y patrimonio</h2>

            <div class="mapping-detail-text">
                <?php the_content(); ?>
            </div>

        </section>

        <?php if ($datos) : ?>

            <section class="mapping-detail-map">

                <span class="mapping-eyebrow">CÓMO LLEGAR</span>

                <h2>Encuentra su ubicación</h2>

              <div
    id="mapping-map"
    data-lat="<?php echo esc_attr($datos['latitud']); ?>"
    data-lng="<?php echo esc_attr($datos['longitud']); ?>"
    data-title="<?php echo esc_attr(get_the_title()); ?>"
    aria-label="Mapa de ubicación del lugar"
></div>

            </section>

        <?php endif; ?>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
