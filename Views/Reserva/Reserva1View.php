<section class="cont1R">
  <div class="subcont1R">
    <form id="formReserva" class="reservaForm">
      <h2>Reserva tu próxima aventura</h2>

      <label for="">¿Desde donde sales?</label>
      <select id="salida" name="salida" required>
        <option value="">Aeropuerto de despegue</option>
        <option value="china">Cantón, China</option>
        <option value="inglaterra">Londres, Reino Unido</option>
        <option value="eau">Dubái, EAU</option>
        <option value="eeuu">Chicago, EE.UU</option>
        <option value="españa">Madrid, España</option>
      </select>

      <label for="fecha">¿Cuándo quieres viajar?</label>
      <input type="date" id="fecha" name="fecha" required >

      <label for="continente">¿A qué continente quieres ir?</label>
      <select id="continente" name="continente" required>
        <option value="">Selecciona un continente</option>
        <option value="africa">África</option>
        <option value="europa">Europa</option>
        <option value="asia">Asia</option>
        <option value="america">América</option>
        <option value="oceania">Oceanía</option>
      </select>

      <label for="pais">Elige el país</label>
      <select id="pais" name="pais" required>
        <option value="">Selecciona un país</option>
      </select>

      <label for="cantidad">Cantidad de billetes</label>
      <input type="number" id="cantidad" name="cantidad" min="1" max="10" value="1" required>

      <button type="submit" id="SubmitReservas">¡Reservar ahora!</button>
    </form>
  </div>
</section>