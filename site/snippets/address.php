<h2 itemprop="name"><?php echo $company_name; ?></h2>
<?php if ( !empty( $tagline ) ) { echo '<p itemprop=”description”>' . $tagline . '</p>';} ?>
<address  role=”contentinfo” itemprop=”address” itemscope itemtype=”http://schema.org/PostalAddress”>
    <p itemprop=”streetAddress”><?php echo $address_1; ?><br>
    <span itemprop=”addressLocality”><?php echo $address_city; ?>, <?php echo $address_state; ?> </span>
    <span itemprop="postalCode"><?php echo $address_zip; ?></span>,
    <span itemprop="addressCountry">United States</span><br>
    Tel: <a itemprop=”telephone” href="tel:+01-<?php echo $tele_office; ?>"><?php echo $tele_office; ?></a><br>
    Cell: <a itemprop=”telephone” href="tel:+01-<?php echo $tele_cell; ?>"><?php echo $tele_cell; ?></a><br>
    Fax: <span itemprop=”faxNumber”><?php echo $fax; ?></span><br>
    E-mail: <a href="mailto:<?php echo $email; ?>" itemprop="email" aria-describedby="send-email"><?php echo $email; ?></a></p>
</address>