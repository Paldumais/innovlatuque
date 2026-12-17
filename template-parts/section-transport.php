<?php
/** Horaire intermunicipal de la page d'accueil. */
$trips = innovlatuque_transport_schedule();
?>
<section class="site-width transport" id="transport">
	<h2 class="section-heading" data-lang="busTitle">Transport intermunicipal</h2>
	<?php if ( $trips ) : ?>
		<p data-lang="busNote">Horaire régulier · Aucun départ indiqué le samedi.</p>
		<?php foreach ( array_chunk( $trips, 2 ) as $index => $pair ) : ?>
			<details>
				<?php if ( 0 === $index ) : ?>
					<summary data-lang="busWeek">Du lundi au jeudi</summary>
				<?php else : ?>
					<summary data-lang="busWeekend">Vendredi et dimanche</summary>
				<?php endif; ?>
				<div class="transport-routes">
					<?php foreach ( $pair as $trip ) : ?>
						<div>
							<h3><?php echo esc_html( key( $trip ) . ' → ' . array_key_last( $trip ) ); ?></h3>
							<dl>
								<?php foreach ( $trip as $stop => $time ) : ?>
									<div><dt><?php echo esc_html( $stop ); ?></dt><dd><?php echo esc_html( $time ); ?></dd></div>
								<?php endforeach; ?>
							</dl>
						</div>
					<?php endforeach; ?>
				</div>
			</details>
		<?php endforeach; ?>
	<?php else : ?>
		<p data-lang="busError">L’horaire est temporairement indisponible ici.</p>
	<?php endif; ?>
	<a href="<?php echo esc_url( INNOVLATUQUE_CTACHSM ); ?>" data-lang="busLink">Consulter l’horaire et les points d’embarquement du CTACHSM</a>
</section>
