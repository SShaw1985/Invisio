<?php
/**
 * Team profiles list (Meet the team).
 *
 * @package Invisio
 */

$members = include INVISIO_DIR . '/inc/team-members.php';
$email   = invisio_email();

// Prefer local photos when names match known assets.
$local_photos = array(
	'Tony Shore'       => 'tony.png',
	'Louise Macnamara' => 'Louise.jpg',
	'Hannah Shaw'      => 'Hannah.jpeg',
);
?>
    <section class="surface-dim team-profiles" id="team">
      <div class="wrap team-profiles-list">
        <?php foreach ( (array) $members as $member ) : ?>
          <?php
          $name = isset( $member['name'] ) ? $member['name'] : '';
          $role = isset( $member['role'] ) ? $member['role'] : '';
          $img  = isset( $member['img'] ) ? $member['img'] : '';
          $bios = isset( $member['bios'] ) ? (array) $member['bios'] : array();
          if ( isset( $local_photos[ $name ] ) ) {
          	$img = invisio_img( $local_photos[ $name ] );
          }
          ?>
          <article class="team-profile">
            <div class="team-profile-media">
              <img class="team-profile-photo" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="120" height="120" loading="lazy">
              <div class="team-profile-social">
                <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( '%s on LinkedIn', 'invisio' ), $name ) ); ?>"><span class="material-symbols-rounded">link</span></a>
                <a href="mailto:<?php echo esc_attr( $email ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'Email %s', 'invisio' ), $name ) ); ?>"><span class="material-symbols-rounded">mail</span></a>
              </div>
            </div>
            <div class="team-profile-body">
              <h2 class="team-profile-heading"><span class="name"><?php echo esc_html( $name ); ?></span><span class="sep">|</span><span class="role"><?php echo esc_html( $role ); ?></span></h2>
              <div class="team-profile-bio">
                <?php foreach ( $bios as $bio ) : ?>
                  <p><?php echo esc_html( $bio ); ?></p>
                <?php endforeach; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
