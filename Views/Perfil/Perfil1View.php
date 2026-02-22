<div id="CojaGrandreInicio">
    <div class="CajaInicio">
        <form id="InicioSesion" method="POST">   
            <h2>Registrar Nuevo Usuario</h2>     
            <div class="CampoPerfil">
                <label>Nombre</label>
                <input type="text" id="nombreUsuario" name="nombreUsuario" required>
            </div>
            <div class="CampoPerfil">
                <label>Correo</label>
                <input type="text" id="emailUsuario" name="emailUsuario" required>
            </div>
            <div class="CampoPerfil">
                <label>Contraseña</label>
                <input type="password" id="contraseñaUsuario" name="contraseñaUsuario" required>
            </div>
            <div class="BotonPerfil">
                <button type="submit" id= "SubmitPerfilCliente" name= "SubmitPerfilCliente">Registrarse</button>
            </div>
            <div style="text-align: center; margin-top: 15px;">
                <a href="Login.php" id="IrALogin" style="color: #003366; text-decoration: none; font-size: 14px;">¿Ya eres usuario de nuestra página? Inicia sesión aquí</a>
            </div>
        </form>
    </div>

</div>
