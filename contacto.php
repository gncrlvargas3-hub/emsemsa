<?php include 'includes/header.php'; ?>
<div class="container">
    <div style="padding: 100px 0; max-width: 600px; margin: 0 auto;">
        <h1 style="color: var(--black); border-bottom: 3px solid var(--turquoise); display: inline-block; padding-bottom: 10px; margin-bottom: 40px;">Contacto</h1>

        <form style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" placeholder="Tu nombre">
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" placeholder="tu@email.com">
            </div>
            <div class="form-group">
                <label>Mensaje</label>
                <textarea rows="5" placeholder="¿En qué podemos ayudarte?"></textarea>
            </div>
            <button type="button" class="btn" style="width: 100%;">Enviar Mensaje</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
