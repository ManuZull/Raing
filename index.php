<?php
include '../views/clientes/index.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema ERP - Ofertas de Cerámicas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    include_once('header.php');
    require_once 'controllers/OfferController.php';
    $offerController = new OfferController();
    $ceramicOffers = $offerController->getActiveCeramicOffers(3);
    ?>

    <main class="container mt-5">
        <h1>Bienvenido al sistema ERP</h1>
        
        <section class="my-5">
            <h2>Ofertas Especiales en Cerámicas</h2>
            <div class="row">
                <?php if ($ceramicOffers): ?>
                    <?php foreach ($ceramicOffers as $offer): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($offer['name']); ?></h5>
                                    <p class="card-text">
                                        Precio Original: $<?php echo number_format($offer['sale_price'], 2); ?><br>
                                        Descuento: <?php echo $offer['discount_percentage']; ?>%<br>
                                        Precio Oferta: $<?php echo number_format($offer['sale_price'] * (1 - $offer['discount_percentage']/100), 2); ?><br>
                                        Válido hasta: <?php echo date('d/m/Y', strtotime($offer['end_date'])); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay ofertas de cerámicas disponibles en este momento.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include_once('footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
