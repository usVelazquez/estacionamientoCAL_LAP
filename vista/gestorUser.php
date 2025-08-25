<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Usuarios - CAL</title>
</head>
<body>
    <div class="container">
        <div class="container-card">
            <div class="text">
                <div class="tittle">
                    <img src="#" alt="iconGestorUsuario">
                    <h4>Lista de Usuarios</h4>
                </div>

                <div class="subtittle">
                    <p>Busca y gestiona usuarios registrados</p>
                </div>
            </div>

            <div class="search">
                <form action="" method="POST">
                    <input type="text" name="search" id="search" placeholder="Buscar por nombre o email">
                    <button>
                        <img src="#" alt="iconSearch">
                    </button>
                </form>
            </div>

            <div class="container-table">
                <div class="table">
                    <div class="column">
                        <p>Usuario</p>
                        <!-- código php para mostrar nombre de usuario, id y rol-->
                    </div>

                    <div class="column">
                        <p>Contacto</p>
                        <!-- código php para mostrar información de contacto del usuario-->
                    </div>

                    <div class="column">
                        <p>Estado</p>
                        <!-- código php para mostrar estado del usuario-->
                    </div>

                    <div class="column">
                        <p>Última Visita</p>
                        <!-- código php para mostrar ultimo día de visita-->
                    </div>

                    <div class="column">
                        <p>Visitas</p>
                        <!-- código php para mostrar # de visitas-->
                    </div>

                    <div class="column">
                        <p>Acciones</p>
                        <a href="#">
                            <img src="#" alt="iconEdit">
                        </a>
                        <a href="#">
                            <img src="#" alt="iconDelete">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>