# Pokémon Management API

Krótki opis:  
Aplikacja REST API do zarządzania Pokémonami. Umożliwia zarządzanie zakazanymi Pokémonami, oraz pobieranie informacji o pokemonach.

Wszystkie endpointy znajdują się w prefiksie `/api` i chronione są middlewarem weryfikującym sekret klucza (`EnsureSecretKeyIsValid`).  
Routes są zorganizowane w grupach, co ułatwia kontrolę dostępu i utrzymanie aplikacji. Połączenie z API jest cacheowane oraz odizolowane osobnym serwisem.

## Wymagania

- PHP >= 8.x  
- Composer  
- sqllite
- Git  

---

## Wymagania

- PHP >= 8.x  
- Composer  
- Git  
- (Opcjonalnie) SQLite – nie wymaga instalacji serwera, bo baza jest plikowa  

---

## Instalacja

1. Sklonuj repozytorium:
    ```bash
    git clone https://github.com/użytkownik/nazwa-repo.git
    cd nazwa-repo
    ```

2. Zainstaluj zależności:
    ```bash
    composer install
    ```

3. Skonfiguruj plik środowiskowy dla SQLite:
    ```bash
    cp .env.example .env
    # w pliku .env ustaw:
    DB_CONNECTION=sqlite
    DB_DATABASE=./database/database.sqlite
    SUPER_SECRET_KEY=twoj_super_tajny_klucz
    ```

4. Utwórz plik bazy danych:
    ```bash
    touch database/database.sqlite
    ```

5. Uruchom migracje:
    ```bash
    php artisan migrate
    ```

---

## Uruchomienie
1. Uruchom serwer developerski:
    ```bash
    php artisan serve
    ```

2. API będzie dostępne pod adresem:  
    ```
    http://localhost:8000
    ```

---

## Endpoints

> **Uwaga:** Wszystkie endpointy (poza `/info`) wymagają nagłówka:  
> `X-SUPER-SECRET-KEY: <SUPER_SECRET_KEY>`

### Zakazane Pokemony (Banned Pokemons)

| Metoda | Endpoint       | Opis                               | Body / Parametry                   | Response (JSON) |
|--------|----------------|-----------------------------------|-----------------------------------|----------------|
| GET    | `/banned`      | Pobierz listę zakazanych Pokémonów | brak                              | `[{"name":"Mewtwo"}]` |
| POST   | `/banned`      | Dodaj zakazanego Pokemona          | `{ "name": "Pikachu" }`           | `['Pokemon Added to banned list' => Pikachu]` |
| DELETE | `/banned/{name}` | Usuń zakazanego Pokemona          | `name` w ścieżce                  | `['Pokemon removed from banned list' => $name]` |

### Własne Pokemony (Custom Pokemons)// 
Nie zdązyłem zaimplementować kontrolera do dodawania custom pokemonów ale brałem je pod uwage w trakcie procesu tworzenia innych endpointów tak jak infoController

| Metoda | Endpoint               | Opis                               | Body / Parametry                                      | Response (JSON) |
|--------|------------------------|-----------------------------------|------------------------------------------------------|----------------|
| GET    | `/custom-pokemons`     | Pobierz wszystkie własne Pokemony | brak                                                 | `[{"id":1,"name":"Charizard","type":"Fire"}]` |
| POST   | `/custom-pokemons`     | Dodaj własnego Pokemona           | `{ "name":"Bulbasaur", "type":"Grass" }`            | `{"id":2,"name":"Bulbasaur","type":"Grass"}` |
| PUT    | `/custom-pokemons/{id}` | Zaktualizuj Pokemona             | `{ "name":"Ivysaur", "type":"Grass/Poison" }`       | `{"id":2,"name":"Ivysaur","type":"Grass/Poison"}` |
| DELETE | `/custom-pokemons/{id}` | Usuń własnego Pokemona           | `id` w ścieżce                                       | `{"message":"Custom Pokemon removed"}` |

### Informacje (Info)

| Metoda | Endpoint | Opis                             | Body / Parametry         | Response (JSON) |
|--------|----------|---------------------------------|-------------------------|----------------|
| POST   | `/info`  | Pobierz informacje o wybranych Pokémonach | `{ "names": ["Pikachu", "Bulbasaur"] }` | `[{"name":"Pikachu","type":"Electric","abilities":["Static","Lightning Rod"]},{"name":"Bulbasaur","type":"Grass/Poison","abilities":["Overgrow","Chlorophyll"]}]` 
---

## Przykłady użycia

```bash
# Pobierz zakazane Pokemony
curl -X GET http://localhost:8000/banned -H "SUPER_SECRET_KEY: twoj_tajny_klucz""

# Dodaj zakazanego Pokemona
curl -X POST http://localhost:8000/banned \
  -H "Content-Type: application/json" \
  -H "SUPER_SECRET_KEY: twoj_tajny_klucz" \
  -d '{"name":"Pikachu"}'

# Pobierz informacje o Pokemonie
curl -X POST http://localhost:8000/info \
  -H "Content-Type: application/json" \
  -d '{"pokemon":"Pikachu"}'
