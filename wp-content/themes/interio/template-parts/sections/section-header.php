<?php decorme_header_image();  ?>
<!--===// Start: Main Header
=================================-->
<header id="main-header" class="main-header header-two">
	<!--===// Start: Navigation Wrapper
	=================================-->
	<div class="navigation-wrapper">
		<!--===// Start: Main Desktop Navigation
		=================================-->
		<div class="main-navigation-area d-none d-lg-block">
			<div class="main-navigation <?php echo esc_attr(decorme_sticky_menu()); ?>">
				<div class="container">
					<div class="row">
						<div class="col-3 my-auto">
							<div class="logo">
								<?php decorme_logo_site_ttl_description(); ?>
							</div>
						</div>
						<div class="col-9 my-auto">
							<nav class="navbar-area">
								<div class="main-navbar">
									<?php decorme_header_menu_navigation(); ?>
								</div>
								<div class="main-menu-right">
									<ul class="menu-right-list">
										<?php do_action('interio_hdr_search'); ?>	
										<?php do_action('interio_hdr_cart'); ?>
										<?php
										$interio_hs_hdr_ct_info		=	get_theme_mod('hs_hdr_ct_info','1');
										$interio_hdr_ct_info_ttl	=	get_theme_mod('hdr_ct_info_ttl','CALL FOR ESTIMATE');
										$interio_hdr_ct_info_subttl	=	get_theme_mod('hdr_ct_info_subttl','70 975 975 70');
										if($interio_hs_hdr_ct_info == '1'){
										?>
											<li class="content-list">
												<aside class="widget widget-contact">
													<div class="contact-area">
														<div class="contact-info">
															<?php if(!empty($interio_hdr_ct_info_ttl)): ?>
																<h4 class="title"><?php echo wp_kses_post($interio_hdr_ct_info_ttl); ?></h4>
															<?php endif; ?>	
															<?php if(!empty($interio_hdr_ct_info_subttl)): ?>	
																<p class="text"><?php echo wp_kses_post($interio_hdr_ct_info_subttl); ?></p>
															<?php endif; ?>	
														</div>
													</div>
												</aside>
											</li>
										<?php } ?>
									</ul>
								</div>
							</nav>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--===// End:  Main Desktop Navigation
		=================================-->
		<!--===// Start: Main Mobile Navigation
		=================================-->
		<div class="main-mobile-nav <?php echo esc_attr(decorme_sticky_menu()); ?>">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="main-mobile-menu">
							<div class="mobile-logo">
								<div class="logo">
									<?php decorme_logo_site_ttl_description(); ?>
								</div>
							</div>
							<div class="menu-collapse-wrap">
								<div class="hamburger-menu">
									<button type="button" class="menu-collapsed" aria-label="<?php esc_attr_e( 'Menu Collaped', 'interio' ); ?>">
									<div class="top-bun"></div>
									<div class="meat"></div>
									<div class="bottom-bun"></div>
									</button>
								</div>
							</div>
							<div class="main-mobile-wrapper">
								<div id="mobile-menu-build" class="main-mobile-build">
									<button type="button" class="header-close-menu close-style" aria-label="<?php esc_attr_e( 'Header Close Menu', 'interio' ); ?>"></button>
								</div>
								<div class="main-mobile-overlay" tabindex="-1"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--===// End: Main Mobile Navigation
		=================================-->
	</div>
	<!--===// End: Navigation Wrapper
	=================================-->
</header>
<!-- End: Main Header
=================================-->