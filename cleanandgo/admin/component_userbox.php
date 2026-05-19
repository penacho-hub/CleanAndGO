<div style="
    width: calc(100% + 40px);
    margin-left: -20px;
    margin-right: -20px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    padding: 25px 20px;
    border-radius: 0;
    text-align: center;
    color: white;
    margin-bottom: 25px;
    box-sizing: border-box;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
">
    <strong style="font-size: 1.2rem; display:block; margin-bottom: 8px;">
        <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
    </strong>
    <span style="font-size: 0.95rem; opacity: 0.95;">
        <?php echo htmlspecialchars($_SESSION['usuario_email']); ?>
    </span>
</div>
