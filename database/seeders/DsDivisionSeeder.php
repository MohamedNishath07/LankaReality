<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\DsDivision;
use Illuminate\Database\Seeder;

class DsDivisionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Colombo' => ['Colombo', 'Kaduwela', 'Kesbewa', 'Kolonnawa', 'Kotte', 'Maharagama', 'Moratuwa', 'Padukka', 'Ratmalana', 'Seethawaka', 'Thimbirigasyaya'],
            'Gampaha' => ['Attanagalla', 'Biyagama', 'Divulapitiya', 'Dompe', 'Gampaha', 'Ja-Ela', 'Katana', 'Kelaniya', 'Mahara', 'Minuwangoda', 'Mirigama', 'Negombo', 'Wattala'],
            'Kalutara' => ['Agalawatta', 'Bandaragama', 'Beruwala', 'Bulathsinhala', 'Horana', 'Ingiriya', 'Kalutara', 'Madurawala', 'Mathugama', 'Millaniya', 'Palindanuwara', 'Panadura', 'Walallavita'],
            'Kandy' => ['Akurana', 'Delthota', 'Doluwa', 'Ganga Ihala Korale', 'Harispattuwa', 'Hatharaliyadda', 'Kandy Four Gravets', 'Kundasale', 'Medadumbara', 'Minipe', 'Panvila', 'Pasbage Korale', 'Pathadumbara', 'Pathahewaheta', 'Poojapitiya', 'Thumpane', 'Udadumbara', 'Udapalatha', 'Yatinuwara'],
            'Matale' => ['Ambanganga Korale', 'Dambulla', 'Galewela', 'Laggala-Pallegama', 'Matale', 'Naula', 'Pallepola', 'Rattota', 'Ukuwela', 'Wilgamuwa'],
            'Nuwara Eliya' => ['Ambagamuwa', 'Hanguranketha', 'Kothmale', 'Nuwara Eliya', 'Walapane'],
            'Galle' => ['Akmeemana', 'Ambalangoda', 'Baddegama', 'Balapitiya', 'Benthota', 'Bope-Poddala', 'Elpitiya', 'Galle Four Gravets', 'Gonapinuwala', 'Habaraduwa', 'Hikkaduwa', 'Imaduwa', 'Karandeniya', 'Nagoda', 'Neluwa', 'Niyagama', 'Thawalama', 'Welivitiya-Divithura', 'Yakkalamulla'],
            'Matara' => ['Akuressa', 'Athuraliya', 'Devinuwara', 'Dickwella', 'Hakmana', 'Kamburupitiya', 'Kirinda Puhulwella', 'Kotapola', 'Malimbada', 'Matara Four Gravets', 'Mulatiyana', 'Pasgoda', 'Pitabeddara', 'Thihagoda', 'Weligama', 'Welipitiya'],
            'Hambantota' => ['Ambalantota', 'Angunakolapelessa', 'Beliatta', 'Hambantota', 'Katuwana', 'Lunugamvehera', 'Okewela', 'Sooriyawewa', 'Tangalle', 'Thissamaharama', 'Weeraketiya'],
            'Jaffna' => ['Delft', 'Island North (Kayts)', 'Island South (Velanai)', 'Jaffna', 'Karainagar', 'Nallur', 'Thenmaradchi (Chavakachcheri)', 'Vadamaradchi East (Maruthankerny)', 'Vadamaradchi North (Point Pedro)', 'Vadamaradchi South-West (Karaveddy)', 'Valikamam East (Kopay)', 'Valikamam North (Tellippalai)', 'Valikamam South (Uduvil)', 'Valikamam South-West (Sandilipay)', 'Valikamam West (Chankanai)'],
            'Kilinochchi' => ['Kandavalai', 'Karachchi', 'Pachchilaipalli', 'Poonakary'],
            'Mannar' => ['Madhu', 'Mannar', 'Manthai West', 'Musali', 'Nanattan'],
            'Mullaitivu' => ['Maritimepattu', 'Oddusuddan', 'Puthukudiyiruppu', 'Thunukkai', 'Welioya'],
            'Vavuniya' => ['Vavuniya', 'Vavuniya North', 'Vavuniya South', 'Vengalacheddikulam'],
            'Trincomalee' => ['Gomarankadawala', 'Kantalai', 'Kinniya', 'Kuchchaveli', 'Morawewa', 'Muttur', 'Padavi Sri Pura', 'Seruwila', 'Thampalakamam', 'Trincomalee Town and Gravets', 'Verugal'],
            'Batticaloa' => ['Batticaloa', 'Eravur Pattu', 'Eravur Town', 'Kattankudy', 'Koralai Pattu', 'Koralai Pattu Central', 'Koralai Pattu North', 'Koralai Pattu South', 'Koralai Pattu West', 'Manmunai North', 'Manmunai South & Eruvil Pattu', 'Manmunai South West', 'Manmunai West', 'Porativu Pattu'],
            'Ampara' => ['Addalaichenai', 'Akkaraipattu', 'Alayadivembu', 'Ampara', 'Damana', 'Dehiattakandiya', 'Irakkamam', 'Kalmunai', 'Karaitivu', 'Lahugala', 'Mahaoya', 'Navithanveli', 'Ninthavur', 'Padiyathalawa', 'Pothuvil', 'Sainthamaruthu', 'Sammanthurai', 'Thirukkovil', 'Uhana'],
            'Kurunegala' => ['Alawwa', 'Bamunakotuwa', 'Bingiriya', 'Galgamuwa', 'Ganewatta', 'Giribawa', 'Ibbagamuwa', 'Kobeigane', 'Kotavehera', 'Kuliyapitiya East', 'Kuliyapitiya West', 'Kurunegala', 'Mahawa', 'Mallawapitiya', 'Maspotha', 'Mawathagama', 'Narammala', 'Nikaweratiya', 'Panduwasnuwara East', 'Panduwasnuwara West', 'Pannala', 'Polgahawela', 'Potuvil (Rideegama)', 'Rasnayakapura', 'Rideegama', 'Udubaddawa', 'Wariyapola', 'Weerambugedara'],
            'Puttalam' => ['Anamaduwa', 'Arachchikattuwa', 'Chilaw', 'Dankotuwa', 'Kalpitiya', 'Karuwalagaswewa', 'Madampe', 'Mahakumbukkadawala', 'Mundal', 'Nattandiya', 'Norochcholai', 'Pallama', 'Puttalam', 'Vanathavilluwa', 'Wennappuwa'],
            'Anuradhapura' => ['Galnewa', 'Galenbindunuwewa', 'Horowpothana', 'Ipalogama', 'Kahatagasdigiliya', 'Kebithigollewa', 'Kekirawa', 'Mahavilachchiya', 'Medawachchiya', 'Mihintale', 'Nachchadoowa', 'Nochchiyagama', 'Nuwaragam Palatha Central', 'Nuwaragam Palatha East', 'Padaviya', 'Palagala', 'Palugaswewa', 'Rajanganaya', 'Rambewa', 'Thalawa', 'Thambuttegama', 'Thirappane'],
            'Polonnaruwa' => ['Dimbulagala', 'Elahera', 'Hingurakgoda', 'Lankapura', 'Medirigiriya', 'Polonnaruwa Town', 'Thamankaduwa', 'Welikanda'],
            'Badulla' => ['Badulla', 'Bandarawela', 'Ella', 'Haldummulla', 'Hali-Ela', 'Haputale', 'Kandaketiya', 'Lunugala', 'Mahiyanganaya', 'Meegahakivula', 'Passara', 'Rideemaliyadda', 'Soranathota', 'Uva-Paranagama', 'Welimada'],
            'Monaragala' => ['Badalkumbura', 'Bibile', 'Buttala', 'Katharagama', 'Madulla', 'Medagama', 'Monaragala', 'Sevanagala', 'Siyambalanduwa', 'Thanamalwila', 'Wellawaya'],
            'Ratnapura' => ['Ayagama', 'Balangoda', 'Eheliyagoda', 'Elapattha', 'Embilipitiya', 'Godakawela', 'Imbulpe', 'Kahawatta', 'Kalawana', 'Kiriella', 'Kolonna', 'Kuruvita', 'Nivitigala', 'Opanayake', 'Pelmadulla', 'Ratnapura', 'Weligepola'],
            'Kegalle' => ['Aranayaka', 'Bulathkohupitiya', 'Dehiovita', 'Deraniyagala', 'Galigamuwa', 'Kegalle', 'Mawanella', 'Rambukkana', 'Ruwanwella', 'Warakapola', 'Yatiyanthota'],
        ];

        foreach ($data as $districtName => $divisions) {
            $district = District::where('name', $districtName)->first();
            if (! $district) {
                continue;
            }
            foreach ($divisions as $division) {
                DsDivision::firstOrCreate([
                    'district_id' => $district->id,
                    'name' => $division,
                ]);
            }
        }
    }
}
