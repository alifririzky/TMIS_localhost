<!-- Tekanan -->
<tr>
    <td rowspan="3">Tekanan (bar)</td>
    <td>Boiler</td>
    <td><?= $data['shift_1']['bo_tekanan']['boiler'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_tekanan']['boiler'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_tekanan']['boiler'] ?? '-' ?></td>
    <td rowspan="3">-</td>
</tr>
<tr>
    <td>Steam Header</td>
    <td><?= $data['shift_1']['bo_tekanan']['steam_header'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_tekanan']['steam_header'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_tekanan']['steam_header'] ?? '-' ?></td>
</tr>
<tr>
    <td>Autoclave</td>
    <td><?= $data['shift_1']['bo_tekanan']['autoclave'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_tekanan']['autoclave'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_tekanan']['autoclave'] ?? '-' ?></td>
</tr>

<!-- Suhu Feed Water -->
<tr>
    <td rowspan="3">Suhu Feed Water (°C)</td>
    <td>Output</td>
    <td><?= $data['shift_1']['bo_feedwater']['output'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_feedwater']['output'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_feedwater']['output'] ?? '-' ?></td>
    <td rowspan="3">-</td>
</tr>
<tr>
    <td>Input</td>
    <td><?= $data['shift_1']['bo_feedwater']['input'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_feedwater']['input'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_feedwater']['input'] ?? '-' ?></td>
</tr>
<tr>
    <td>Delta T</td>
    <td><?= $data['shift_1']['bo_feedwater']['delta_T'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_feedwater']['delta_T'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_feedwater']['delta_T'] ?? '-' ?></td>
</tr>

<!-- Frekuensi -->
<tr>
    <td rowspan="2">Frekuensi (Hz)</td>
    <td>FD</td>
    <td><?= $data['shift_1']['bo_frekuensi']['FD'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_frekuensi']['FD'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_frekuensi']['FD'] ?? '-' ?></td>
    <td rowspan="2">-</td>
</tr>
<tr>
    <td>ID</td>
    <td><?= $data['shift_1']['bo_frekuensi']['ID'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_frekuensi']['ID'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_frekuensi']['ID'] ?? '-' ?></td>
</tr>

<!-- Setelan Boiler -->
<tr>
    <td rowspan="2">Setelan Boiler</td>
    <td>Hidup</td>
    <td><?= $data['shift_1']['bo_setelanboiler']['hidup'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_setelanboiler']['hidup'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_setelanboiler']['hidup'] ?? '-' ?></td>
    <td rowspan="2">-</td>
</tr>
<tr>
    <td>Mati</td>
    <td><?= $data['shift_1']['bo_setelanboiler']['mati'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_setelanboiler']['mati'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_setelanboiler']['mati'] ?? '-' ?></td>
</tr>

<!-- Pemakaian -->
<tr>
    <td rowspan="3">Pemakaian</td>
    <td>SCT I</td>
    <td><?= $data['shift_1']['bo_pemakaian']['SCT_I'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_pemakaian']['SCT_I'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_pemakaian']['SCT_I'] ?? '-' ?></td>
    <td rowspan="3">-</td>
</tr>
<tr>
    <td>BWT II</td>
    <td><?= $data['shift_1']['bo_pemakaian']['BWT_II'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_pemakaian']['BWT_II'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_pemakaian']['BWT_II'] ?? '-' ?></td>
</tr>
<tr>
    <td>Garam</td>
    <td><?= $data['shift_1']['bo_pemakaian']['garam'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_pemakaian']['garam'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_pemakaian']['garam'] ?? '-' ?></td>
</tr>

<!-- Persediaan -->
<tr>
    <td rowspan="4">Persediaan</td>
    <td>SCT I</td>
    <td><?= $data['shift_1']['bo_persediaan']['SCT_I'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_persediaan']['SCT_I'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_persediaan']['SCT_I'] ?? '-' ?></td>
    <td rowspan="4">-</td>
</tr>
<tr>
    <td>BWT II</td>
    <td><?= $data['shift_1']['bo_persediaan']['BWT_II'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_persediaan']['BWT_II'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_persediaan']['BWT_II'] ?? '-' ?></td>
</tr>
<tr>
    <td>Garam</td>
    <td><?= $data['shift_1']['bo_persediaan']['garam'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_persediaan']['garam'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_persediaan']['garam'] ?? '-' ?></td>
</tr>
<tr>
    <td>Bahan Bakar</td>
    <td><?= $data['shift_1']['bo_persediaan']['bahan_bakar'] ?? '-' ?></td>
    <td><?= $data['shift_2']['bo_persediaan']['bahan_bakar'] ?? '-' ?></td>
    <td><?= $data['shift_3']['bo_persediaan']['bahan_bakar'] ?? '-' ?></td>
</tr>
