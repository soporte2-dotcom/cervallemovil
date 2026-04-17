<?php
    if ($_SESSION["rol_id"]==1){
?>
            <nav class="side-menu">
                <ul class="side-menu-list">
                    <li class="blue-dirty">
                        <a href="..\Usuario\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Usuario</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Conceptos\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Conceptos</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Novedad\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Tipo de Novedad</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\ConceptoNovedad\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Concepto por Novedad</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Novedades_producto\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades X Producto</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consultar_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Merma Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consultar_Dev\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Dev Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Merma Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Dev_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Dev Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Frigo</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_prod\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/Produc</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_vend_prod\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/Vend/Produc</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_cliente\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/cliente</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_ciudad\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/ciudad</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Reporte\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Merma X kilos X Porc</span>
                        </a>
                    </li>
                   
                </ul>
            </nav>
<?php
    }elseif($_SESSION["rol_id"]==4 || $_SESSION["rol_id"]==5 || $_SESSION["rol_id"]==11 ){
?>

            <nav class="side-menu">
                <ul class="side-menu-list">

                    <li class="blue-dirty">
                        <a href="..\Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades</span>
                        </a>
                    </li>
                    
                    <li class="blue-dirty">
                        <a href="..\Consultar_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Frigopork</span>
                        </a>
                    </li>
                   
                </ul>
            </nav>
<?php
    }elseif ($_SESSION["rol_id"]==7){
?>

            <nav class="side-menu">
                <ul class="side-menu-list">

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Frigo</span>
                        </a>
                    </li>
                   
                </ul>
            </nav>

<?php
}elseif ($_SESSION["rol_id"]==3){
?>
            <nav class="side-menu">
                <ul class="side-menu-list">

                    <li class="blue-dirty">
                        <a href="..\Consultar_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Frigo</span>
                        </a>
                    </li>
                   
                </ul>
            </nav>
<?php
}elseif ($_SESSION["rol_id"]==8){
?>
            <nav class="side-menu">
                <ul class="side-menu-list">

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Frigo</span>
                        </a>
                    </li>
                   
                </ul>
            </nav>

<?php
}elseif ($_SESSION["rol_id"]==10){
?>
            <nav class="side-menu">
                <ul class="side-menu-list">

                    <li class="blue-dirty">
                        <a href="..\Consultar_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Merma Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consultar_Dev\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Dev Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Merma Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Dev_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Dev Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Frigo</span>
                        </a>
                    </li>
                   
                </ul>
            </nav>
<?php
}else{
?>      
            <nav class="side-menu">
                <ul class="side-menu-list">
                    <li class="blue-dirty">
                        <a href="..\Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consultar_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Merma Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consultar_Dev\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Dev Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Merma Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Consul_Dev_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Novedades Dev Frigopork</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Acopi</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Historico_Novedades_frigopork\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Historico Novedades Frigo</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_prod\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/Produc</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_vend_prod\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/Vend/Produc</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_cliente\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/cliente</span>
                        </a>
                    </li>

                    <li class="blue-dirty">
                        <a href="..\Prom_fecha_ciudad\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Report Fecha/ciudad</span>
                        </a>
                    </li>
                   
                    <li class="blue-dirty">
                        <a href="..\Reporte\">
                            <span class="glyphicon glyphicon-th"></span>
                            <span class="lbl">Merma X kilos X Porc</span>
                        </a>
                    </li>

                </ul>
            </nav>
<?php
    }
?>