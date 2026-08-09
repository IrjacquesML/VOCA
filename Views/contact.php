<?php $pageTitle = 'Contact'; $pageDescription = 'Contactez VOCA pour toute question ou demande d\'information'; ?>

<!-- Contact Section -->
<section class="contact">
    <div class="container">
        <div class="contact__content">
            <div class="contact__info">
                <h1>Contact</h1>
                <h2>Entrons en contact</h2>
                <p>Que vous souhaitiez devenir partenaire, faire un don ou simplement en savoir plus sur nos actions, n'hésitez pas à nous contacter.</p>
                
                <div class="contact__methods">
                    <div class="contact-method">
                        <div class="contact-method__icon">📧</div>
                        <h3>Email</h3>
                        <p><a href="mailto:ikovocardc@gmail.com">ikovocardc@gmail.com</a></p>
                        <p><a href="mailto:voca@ong.org">voca@ong.org</a></p>
                        <p><a href="mailto:dirg@voca.org">dirg@voca.org</a></p>
                        <p>Pour toute question générale</p>
                    </div> 
                    
                    <div class="contact-method">
                        <div class="contact-method__icon">📞</div>
                        <h3>Téléphone</h3>
                        <p><a href="tel:+33123456789">+243814733000</a></p>
                        <p>Lundi-Vendredi, 9h-18h</p>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-method__icon">📍</div>
                        <h3>Adresse</h3>
                        <p>Adresse: 59 Avenue Mont Virunga, KINSHASA-GOMBE<br>RDC</p>
                        <p>Siège social</p>
                    </div>
                </div>
                
                <div class="contact__social">
                    <h3>Suivez notre action</h3>
                    <div class="social-links">
                        <a href="#" class="social-link social-link--facebook">Facebook</a>
                        <a href="#" class="social-link social-link--twitter">Twitter</a>
                        <a href="#" class="social-link social-link--linkedin">LinkedIn</a>
                        <a href="#" class="social-link social-link--instagram">Instagram</a>
                    </div>
                </div>
            </div>
            
            <div class="contact__form">
                <h2>Envoyez-nous un message</h2>
                
                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="alert alert--error">
                        <strong>Erreur:</strong> Veuillez corriger les erreurs ci-dessous.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>index.php?route=contact" class="form">
                    <input type="hidden" name="csrf_token" value="<?= $this->generateCSRFToken() ?>">
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Nom complet *</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <span class="form-error"><?= htmlspecialchars($errors['name']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?= htmlspecialchars($data['email'] ?? '') ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <span class="form-error"><?= htmlspecialchars($errors['email']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">Sujet *</label>
                        <input type="text" id="subject" name="subject" class="form-control" 
                               value="<?= htmlspecialchars($data['subject'] ?? '') ?>" required>
                        <?php if (isset($errors['subject'])): ?>
                            <span class="form-error"><?= htmlspecialchars($errors['subject']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="6" required><?= htmlspecialchars($data['message'] ?? '') ?></textarea>
                        <?php if (isset($errors['message'])): ?>
                            <span class="form-error"><?= htmlspecialchars($errors['message']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn--primary btn--large">Envoyer le message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq">
    <div class="container">
        <div class="section-header">
            <h2>Questions fréquentes</h2>
            <p>Retrouvez les réponses aux questions que vous nous posez le plus souvent</p>
        </div>
        
        <div class="faq__list">
            <div class="faq-item">
                <h3 class="faq-question">Comment faire un don à VOCA ?</h3>
                <div class="faq-answer">
                    <p>Vous pouvez faire un don en ligne via notre formulaire de don sécurisé, par virement bancaire ou par chèque. Tous les modes de paiement sont détaillés sur notre page de don.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <h3 class="faq-question">Comment devenir bénévole ?</h3>
                <div class="faq-answer">
                    <p>Nous recrutons régulièrement des bénévoles pour nos missions sur le terrain et pour nos bureaux. Envoyez-nous votre CV et lettre de motivation à benevolat@voca.org.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <h3 class="faq-question">Où intervient VOCA ?</h3>
                <div class="faq-answer">
                    <p>VOCA intervient dans plus de 45 pays à travers le monde, principalement en Afrique subsaharienne, au Moyen-Orient, en Asie du Sud-Est et en Amérique Latine.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <h3 class="faq-question">Comment sont utilisés les dons ?</h3>
                <div class="faq-answer">
                    <p>87% de nos ressources sont directement allouées à nos actions terrain. Seulement 13% sont consacrés aux frais de fonctionnement et de collecte.</p>
                </div>
            </div>
        </div>
    </div>
</section>
