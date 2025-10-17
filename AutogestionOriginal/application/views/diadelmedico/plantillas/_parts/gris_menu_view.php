<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto h-100">
                        <li class="nav-item">
                            <a class="nav-link <?= $xMenu[0] ?>" href="<?= base_url('user')?>">
                                <i class="fas fa-user-alt"></i>
                                Inicio 
								<span class="sr-only">(current)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  <?= $xMenu[1] ?>" href="<?= base_url('liquidaciones')?>">
                                <i class="fas fa-money-check-alt"></i>
                                Liquidaciones
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= $xMenu[2]?>" href="<?= base_url('facturaciones')?>">
                                <i class="fas fa-file-medical-alt"></i>
                                Facturación 
								
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="accounts.html">
                                <i class="fas fa-file-invoice-dollar"></i>
                                Nomencladores
                            </a>
                        </li>
						
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"></i>
                                <span>
                                    Configuración <i class="fas fa-angle-down"></i>
                                </span>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="#">Pefil</a>
                                <a class="dropdown-item" href="#">Cambio de Clave</a>

                            </div>
                        </li>
                    </ul>
					<?php if ($this->ion_auth->logged_in()): ?>
						<ul class="navbar-nav">
							<li class="nav-item">
								<a class="nav-link d-block" href="<?= base_url('user/logout')?>">
									<?=$usuario;?>, <b>Salir</b>
								</a>
							</li>
						</ul>
					<?php endif; ?>	
                </div>
