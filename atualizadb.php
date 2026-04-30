<?php

/**
 * ***************************************************************************
 * sitemap.php
 * Gerador sitemap.xml para nool.com.br
 * ***************************************************************************
 */
/**
 * ***************************************************************************
 * conexão com o banco de dados
 * Usuário com restrições para apenas consultas
 * ***************************************************************************
 */
setlocale(LC_CTYPE, 'pt_BR');
$servidor = filter_input(INPUT_SERVER, 'SERVER_NAME', FILTER_SANITIZE_STRING);
if ($servidor == 'so24h.com') {
    $connect = mysqli_connect("localhost", "u542666347_so24h_olecr", "Upperam1", "u542666347_so24h_dbguide");
} else {
    $connect = mysqli_connect("localhost", "u542666347_nool_olecr", "Upperam1", "u542666347_nool_dbguide");
}
$query = "SELECT DISTINCT"
    . " d.*, "
    . " p.id As person_id, "
    . " p.name As person_name, "
    . " p.alias As person_alias, "
    . " a.district As district,"
    . " a.city As city,"
    . " a.state As state,"
    . " c.name AS category_name, "
    . " s.name AS subcategory_name "
    . " from displays as d "
    . " INNER JOIN persons AS p on d.person_id = p.id"
    . " INNER JOIN categories AS c on d.category_id = c.id"
    . " INNER JOIN subcategories AS s on d.subcategory_id = s.id"
    . " INNER JOIN addresses AS a on d.person_id = a.person_id"
    . " WHERE d.status LIKE 'ativo'"
//    . " AND p.name LIKE '%obel%'"
    . " group by p.id order by p.id";
$result = mysqli_query($connect, $query);

$query = "SELECT * FROM nlists n"
    . " ORDER BY n.label";
$resultNList = mysqli_query($connect, $query);


/**
 * ***************************************************************************
 * Definição das variáveis para montagem das URLs
 * ***************************************************************************
 */
if ($servidor == 'so24h.com') {
    $urlbase = "https://so24h.com";
    $urlbaselista = "https://so24h.com/guide/lists";
    $urlbasenlist = "https://so24h.com/list";
    $urlbasepagina = "https://so24h.com/page";
} else {
    $urlbase = "https://nool.com.br";
    $urlbaselista = "https://nool.com.br/guide/lists";
    $urlbasenlist = "https://nool.com.br/list";
    $urlbasepagina = "https://nool.com.br/page";
}


/**
 * ***************************************************************************
 * Repetindo numero do whatsapp no telefone, para aqueles q não tem telefone Cadastrado
 * ***************************************************************************
 */
while ($row = mysqli_fetch_array($result)) {
    $query = "SELECT * FROM contacts c"
        . " Where c.person_id = " . $row["person_id"]
        . " AND c.type LIKE '%Telefone%'"
        . " ORDER BY c.type";
    $resultContacts = mysqli_query($connect, $query);

    if ($resultContacts->num_rows == 0) {
        echo '<br>' . 'Não tem Telefone... Criando...';

        $query = "SELECT * FROM contacts c"
            . " Where c.person_id = " . $row["person_id"]
            . " AND c.type LIKE '%Whatsapp%'"
            . " ORDER BY c.type";
        $resultContactsWhats = mysqli_query($connect, $query);

        while ($rowContactWhats = mysqli_fetch_array($resultContactsWhats)) {
            $contact_person_id =  $row["person_id"];
            $contact_description =  $rowContactWhats["description"];
        }
        $query = "INSERT INTO contacts VALUES (NULL, '$contact_description', '', 'Telefone', $contact_person_id, '2023-05-23 10:04:03', '2023-05-23 10:04:03', NULL)";
        $insertContacts = mysqli_query($connect, $query);
    } else {
        echo '<br>' . 'Já tem Telefone';
    }

    $query = "SELECT * FROM contacts c"
        . ' Where c.person_id = ' . $row["person_id"]
        . " ORDER BY c.type";
    $resultContacts = mysqli_query($connect, $query);

    echo '<br>' . $row["person_id"] . ' - ' .  $row["person_name"]
        . ' - ' . $row["district"] . ' - ' . $row["city"] . ' - ' . $row["state"]
        . '</br>';

    while ($rowContact = mysqli_fetch_array($resultContacts)) {
        echo $rowContact["type"] . ' - ' . $rowContact["description"] . '<br>';
    }
}

echo '</urlset>' . PHP_EOL;
