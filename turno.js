              function updateCount() {
                const textarea = document.getElementById('observaciones');
                const count = textarea.value.length;
                document.getElementById('charCount').textContent = `${count}/100`;
              }

              document.querySelectorAll('.hora:not(.NoDisp)').forEach(hora => {
                hora.addEventListener('click', () => {
                  const horaSeleccionada = hora.textContent.trim();
                  const card = hora.closest('.card');
                  const diaSeleccionado = card.getAttribute('data-dia');

                  document.getElementById('turno').value = horaSeleccionada;
                  document.getElementById('dia').value = diaSeleccionado;
                  document.getElementById('turnoSeleccionado').textContent = `${diaSeleccionado} a las ${horaSeleccionada}`;
                });
              });