<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="arquivos/">
</head>
<style>
    * {
        text-align: center;
    }
</style>
<body>
    <form method="post">
        <div>
            <input type="text" name="Nome" placeholder="Nome" required>
        </div>
        <div>
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div>
            <input type="tel" name="telefonefilho" placeholder="Celular" required>
        </div>
        <div>
            <input type="tel" name="telefonemae" placeholder="Celular da Mãe ou Pai">
        </div>
        <div>
            <input type="password" name="senha" placeholder="Senha" required>
        </div>
        <div>
            <input type="number" name="RG" placeholder="Digite seu CPF" maxlength="13" required>
        </div>
        <div>
            <select name="lista" text="País" required>
                <option>Selecione uma opção</option>
                <option value="Afghanistan">Afeganistão</option>
                <option value="Åland Islands">Ilhas Aland</option>
                <option value="Albania">Albânia</option>
                <option value="Algeria">Argélia</option>
                <option value="American Samoa">Samoa Americana</option>
                <option value="Andorra">Andorra</option>
                <option value="Angola">Angola</option>
                <option value="Anguilla">Anguila</option>
                <option value="Antarctica">Antártida</option>
                <option value="Antigua and Barbuda">Antígua e Barbuda</option>
                <option value="Argentina">Argentina</option>
                <option value="Armenia">Armênia</option>
                <option value="Aruba">Aruba</option>
                <option value="Australia">Austrália</option>
                <option value="Austria">Áustria</option>
                <option value="Azerbaijan">Azerbaijão</option>
                <option value="Bahamas">Bahamas</option>
                <option value="Bahrain">Barein</option>
                <option value="Bangladesh">Bangladesh</option>
                <option value="Barbados">Barbados</option>
                <option value="Belarus">Bielorrússia</option>
                <option value="Belgium">Bélgica</option>
                <option value="Belize">Belize</option>
                <option value="Benin">Benin</option>
                <option value="Bermuda">Bermudas</option>
                <option value="Bhutan">Butão</option>
                <option value="Bolivia (Plurinational State of)">Bolívia</option>
                <option value="Bosnia and Herzegovina">Bósnia e Herzegovina</option>
                <option value="Botswana">Botsuana</option>
                <option value="Bouvet Island">Ilha Bouvet</option>
                <option value="Brazil">Brasil</option>
                <option value="British Indian Ocean Territory">Território Britânico do Oceano Índico</option>
                <option value="Brunei Darussalam">Brunei</option>
                <option value="Bulgaria">Bulgária</option>
                <option value="Burkina Faso">Burquina Faso</option>
                <option value="Burundi">Burundi</option>
                <option value="Cabo Verde">Cabo Verde</option>
                <option value="Cambodia">Camboja</option>
                <option value="Cameroon">Camarões</option>
                <option value="Canada">Canadá</option>
                <option value="Caribbean Netherlands">Países Baixos Caribenhos</option>
                <option value="Cayman Islands">Ilhas Cayman</option>
                <option value="Central African Republic">República Centro-Africana</option>
                <option value="Chad">Chade</option>
                <option value="Chile">Chile</option>
                <option value="China">China</option>
                <option value="Christmas Island">Ilha Christmas</option>
                <option value="Cocos (Keeling) Islands">Ilhas Cocos (Keeling)</option>
                <option value="Colombia">Colômbia</option>
                <option value="Comoros">Comores</option>
                <option value="Congo">República do Congo</option>
                <option value="Congo, Democratic Republic of the">Congo - Kinshasa</option>
                <option value="Cook Islands">Ilhas Cook</option>
                <option value="Costa Rica">Costa Rica</option>
                <option value="Croatia">Croácia</option>
                <option value="Cuba">Cuba</option>
                <option value="Curaçao">Curaçao</option>
                <option value="Cyprus">Chipre</option>
                <option value="Czech Republic">Tchéquia</option>
                <option value="Côte d'Ivoire">Costa do Marfim</option>
                <option value="Denmark">Dinamarca</option>
                <option value="Djibouti">Djibuti</option>
                <option value="Dominica">Dominica</option>
                <option value="Dominican Republic">República Dominicana</option>
                <option value="Ecuador">Equador</option>
                <option value="Egypt">Egito</option>
                <option value="El Salvador">El Salvador</option>
                <option value="Equatorial Guinea">Guiné Equatorial</option>
                <option value="Eritrea">Eritreia</option>
                <option value="Estonia">Estônia</option>
                <option value="Eswatini (Swaziland)">Essuatíni</option>
                <option value="Ethiopia">Etiópia</option>
                <option value="Falkland Islands (Malvinas)">Ilhas Malvinas</option>
                <option value="Faroe Islands">Ilhas Faroé</option>
                <option value="Fiji">Fiji</option>
                <option value="Finland">Finlândia</option>
                <option value="France">França</option>
                <option value="French Guiana">Guiana Francesa</option>
                <option value="French Polynesia">Polinésia Francesa</option>
                <option value="French Southern Territories">Territórios Franceses do Sul</option>
                <option value="Gabon">Gabão</option>
                <option value="Gambia">Gâmbia</option>
                <option value="Georgia">Geórgia</option>
                <option value="Germany">Alemanha</option>
                <option value="Ghana">Gana</option>
                <option value="Gibraltar">Gibraltar</option>
                <option value="Greece">Grécia</option>
                <option value="Greenland">Groenlândia</option>
                <option value="Grenada">Granada</option>
                <option value="Guadeloupe">Guadalupe</option>
                <option value="Guam">Guam</option>
                <option value="Guatemala">Guatemala</option>
                <option value="Guernsey">Guernsey</option>
                <option value="Guinea">Guiné</option>
                <option value="Guinea-Bissau">Guiné-Bissau</option>
                <option value="Guyana">Guiana</option>
                <option value="Haiti">Haiti</option>
                <option value="Heard Island and Mcdonald Islands">Ilhas Heard e McDonald</option>
                <option value="Honduras">Honduras</option>
                <option value="Hong Kong">Hong Kong, RAE da China</option>
                <option value="Hungary">Hungria</option>
                <option value="Iceland">Islândia</option>
                <option value="India">Índia</option>
                <option value="Indonesia">Indonésia</option>
                <option value="Iran">Irã</option>
                <option value="Iraq">Iraque</option>
                <option value="Ireland">Irlanda</option>
                <option value="Isle of Man">Ilha de Man</option>
                <option value="Israel">Israel</option>
                <option value="Italy">Itália</option>
                <option value="Jamaica">Jamaica</option>
                <option value="Japan">Japão</option>
                <option value="Jersey">Jersey</option>
                <option value="Jordan">Jordânia</option>
                <option value="Kazakhstan">Cazaquistão</option>
                <option value="Kenya">Quênia</option>
                <option value="Kiribati">Quiribati</option>
                <option value="Korea, North">Coreia do Norte</option>
                <option value="Korea, South">Coreia do Sul</option>
                <option value="Kosovo">Kosovo</option>
                <option value="Kuwait">Kuwait</option>
                <option value="Kyrgyzstan">Quirguistão</option>
                <option value="Lao People's Democratic Republic">Laos</option>
                <option value="Latvia">Letônia</option>
                <option value="Lebanon">Líbano</option>
                <option value="Lesotho">Lesoto</option>
                <option value="Liberia">Libéria</option>
                <option value="Libya">Líbia</option>
                <option value="Liechtenstein">Liechtenstein</option>
                <option value="Lithuania">Lituânia</option>
                <option value="Luxembourg">Luxemburgo</option>
                <option value="Macao">Macau, RAE da China</option>
                <option value="Macedonia North">Macedônia do Norte</option>
                <option value="Madagascar">Madagascar</option>
                <option value="Malawi">Malaui</option>
                <option value="Malaysia">Malásia</option>
                <option value="Maldives">Maldivas</option>
                <option value="Mali">Mali</option>
                <option value="Malta">Malta</option>
                <option value="Marshall Islands">Ilhas Marshall</option>
                <option value="Martinique">Martinica</option>
                <option value="Mauritania">Mauritânia</option>
                <option value="Mauritius">Maurício</option>
                <option value="Mayotte">Mayotte</option>
                <option value="Mexico">México</option>
                <option value="Micronesia">Micronésia</option>
                <option value="Moldova">Moldávia</option>
                <option value="Monaco">Mônaco</option>
                <option value="Mongolia">Mongólia</option>
                <option value="Montenegro">Montenegro</option>
                <option value="Montserrat">Montserrat</option>
                <option value="Morocco">Marrocos</option>
                <option value="Mozambique">Moçambique</option>
                <option value="Myanmar (Burma)">Mianmar (Birmânia)</option>
                <option value="Namibia">Namíbia</option>
                <option value="Nauru">Nauru</option>
                <option value="Nepal">Nepal</option>
                <option value="Netherlands">Países Baixos</option>
                <option value="Netherlands Antilles">Curaçao</option>
                <option value="New Caledonia">Nova Caledônia</option>
                <option value="New Zealand">Nova Zelândia</option>
                <option value="Nicaragua">Nicarágua</option>
                <option value="Niger">Níger</option>
                <option value="Nigeria">Nigéria</option>
                <option value="Niue">Niue</option>
                <option value="Norfolk Island">Ilha Norfolk</option>
                <option value="Northern Mariana Islands">Ilhas Marianas do Norte</option>
                <option value="Norway">Noruega</option>
                <option value="Oman">Omã</option>
                <option value="Pakistan">Paquistão</option>
                <option value="Palau">Palau</option>
                <option value="Palestine">Territórios palestinos</option>
                <option value="Panama">Panamá</option>
                <option value="Papua New Guinea">Papua-Nova Guiné</option>
                <option value="Paraguay">Paraguai</option>
                <option value="Peru">Peru</option>
                <option value="Philippines">Filipinas</option>
                <option value="Pitcairn Islands">Ilhas Pitcairn</option>
                <option value="Poland">Polônia</option>
                <option value="Portugal">Portugal</option>
                <option value="Puerto Rico">Porto Rico</option>
                <option value="Qatar">Catar</option>
                <option value="Reunion">Reunião</option>
                <option value="Romania">Romênia</option>
                <option value="Russian Federation">Rússia</option>
                <option value="Rwanda">Ruanda</option>
                <option value="Saint Barthelemy">São Bartolomeu</option>
                <option value="Saint Helena">Santa Helena</option>
                <option value="Saint Kitts and Nevis">São Cristóvão e Névis</option>
                <option value="Saint Lucia">Santa Lúcia</option>
                <option value="Saint Martin">São Martinho</option>
                <option value="Saint Pierre and Miquelon">São Pedro e Miquelão</option>
                <option value="Saint Vincent and the Grenadines">São Vicente e Granadinas</option>
                <option value="Samoa">Samoa</option>
                <option value="San Marino">San Marino</option>
                <option value="Sao Tome and Principe">São Tomé e Príncipe</option>
                <option value="Saudi Arabia">Arábia Saudita</option>
                <option value="Senegal">Senegal</option>
                <option value="Serbia">Sérvia</option>
                <option value="Serbia and Montenegro">Sérvia</option>
                <option value="Seychelles">Seicheles</option>
                <option value="Sierra Leone">Serra Leoa</option>
                <option value="Singapore">Singapura</option>
                <option value="Sint Maarten">Sint Maarten</option>
                <option value="Slovakia">Eslováquia</option>
                <option value="Slovenia">Eslovênia</option>
                <option value="Solomon Islands">Ilhas Salomão</option>
                <option value="Somalia">Somália</option>
                <option value="South Africa">África do Sul</option>
                <option value="South Georgia and the South Sandwich Islands">Ilhas Geórgia do Sul e Sandwich do Sul</option>
                <option value="South Sudan">Sudão do Sul</option>
                <option value="Spain">Espanha</option>
                <option value="Sri Lanka">Sri Lanka</option>
                <option value="Sudan">Sudão</option>
                <option value="Suriname">Suriname</option>
                <option value="Svalbard and Jan Mayen">Svalbard e Jan Mayen</option>
                <option value="Sweden">Suécia</option>
                <option value="Switzerland">Suíça</option>
                <option value="Syria">Síria</option>
                <option value="Taiwan">Taiwan</option>
                <option value="Tajikistan">Tadjiquistão</option>
                <option value="Tanzania">Tanzânia</option>
                <option value="Thailand">Tailândia</option>
                <option value="Timor-Leste">Timor-Leste</option>
                <option value="Togo">Togo</option>
                <option value="Tokelau">Tokelau</option>
                <option value="Tonga">Tonga</option>
                <option value="Trinidad and Tobago">Trinidad e Tobago</option>
                <option value="Tunisia">Tunísia</option>
                <option value="Turkey (Türkiye)">Turquia</option>
                <option value="Turkmenistan">Turcomenistão</option>
                <option value="Turks and Caicos Islands">Ilhas Turcas e Caicos</option>
                <option value="Tuvalu">Tuvalu</option>
                <option value="U.S. Outlying Islands">Ilhas Menores Distantes dos EUA</option>
                <option value="Uganda">Uganda</option>
                <option value="Ukraine">Ucrânia</option>
                <option value="United Arab Emirates">Emirados Árabes Unidos</option>
                <option value="United Kingdom">Reino Unido</option>
                <option value="United States">Estados Unidos</option>
                <option value="Uruguay">Uruguai</option>
                <option value="Uzbekistan">Uzbequistão</option>
                <option value="Vanuatu">Vanuatu</option>
                <option value="Vatican City Holy See">Cidade do Vaticano</option>
                <option value="Venezuela">Venezuela</option>
                <option value="Vietnam">Vietnã</option>
                <option value="Virgin Islands, British">Ilhas Virgens Britânicas</option>
                <option value="Virgin Islands, U.S">Ilhas Virgens Americanas</option>
                <option value="Wallis and Futuna">Wallis e Futuna</option>
                <option value="Western Sahara">Saara Ocidental</option>
                <option value="Yemen">Iêmen</option>
                <option value="Zambia">Zâmbia</option>
                <option value="Zimbabwe">Zimbábue</option>
            </select>
        </div>
        <input type="submit" name="Cadastro" value="Cadastrar">
    </form>

    <?php

   $nome = $_POST["Nome"];
   $email = $_POST["email"];
   $tel1 = $_POST["telefonefilho"];
   $tel2 = $_POST["telefonemae"];
   $senha = $_POST["senha"];
   $rg = $_POST["RG"];
   $pais = $_POST["lista"];

   $linha = "$nome | $email | $tel1 | $tel2 | $senha | $rg | $pais\n";

   file_put_contents("arquivos/registros.txt",$linha, FILE_APPEND);

    ?>
</body>

</html>
