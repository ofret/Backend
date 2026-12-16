# Futbol Actual — Funcionalitats Implementades

## Oriol Fret Castellà

En aquest document s'expliquen de manera clara i senzilla totes les millores i eines que s'han afegit a la pàgina web.

## Funcionalitats Principals

* **Seguretat:** S'han protegit les dades dels usuaris i el funcionament intern de la web. Les contrasenyes no es guarden mai com a text normal, sinó encriptades perquè ningú les pugui llegir. A més, totes les consultes a la base de dades i els textos que escriuen els usuaris es filtren i es revisen per evitar atacs o que algú pugui colar codi maliciós als formularis.
* **reCAPTCHA:** S'ha afegit la casella de verificació de Google ("No soc un robot") als formularis d'accés. Això serveix per assegurar-nos que qui intenta entrar o registrar-se és una persona real i evitar que programes automàtics (*bots*) facin intents massius o omplin la web de correu brossa.
* **Recorda'm (Remember me):** Quan un usuari inicia sessió, pot marcar l'opció de mantenir la sessió oberta. Gràcies a això, encara que tanqui el navegador o torni a entrar al cap d'uns dies des del mateix dispositiu, la web el reconeix automàticament sense haver de tornar a escriure el correu i la contrasenya cada vegada.
* **Autenticació Híbrida (Hybrid Auth):** Els usuaris tenen dues maneres diferents d'entrar al web: creant un compte propi amb el seu correu i contrasenya, o bé iniciant sessió directament amb el seu compte de GitHub en un sol clic. Si entren amb GitHub per primera vegada, el sistema els crea el perfil automàticament.
* **Avatar i Perfil d'Usuari:** Cada usuari registrat disposa d'un apartat personal on pot modificar les seves dades bàsiques (nom d'usuari, correu i contrasenya) i pujar una imatge pròpia per fer-la servir d'avatar. Aquesta foto es mostra a la capçalera de la web mentre té la sessió iniciada.
* **Paginació:** En lloc de mostrar tots els partits de cop en una llista infinita, s'han dividit per pàgines (mostrant-ne un nombre reduït a cada una). D'aquesta manera la pàgina carrega molt més ràpid i l'usuari pot anar passant d'una pàgina a una altra còmodament amb els botons inferiors.
* **Ordenació:** S'ha incorporat un selector perquè cada visitant pugui ordenar els partits com prefereixi. Es poden veure primer els partits més nous, els més antics, els que han tingut més gols en total o els que n'han tingut menys.
* **Barra de cerca:** Hi ha un cercador a la part superior que permet trobar partits ràpidament escrivint una paraula clau, com el nom d'un equip o el títol de la competició. A més, la web guarda un registre de les paraules que es busquen per saber què interessa més als usuaris.
* **Gestió de Partits i Rol Administrador (User Admin):**
  * **Usuaris normals:** Qualsevol usuari que hagi iniciat sessió té un botó per gestionar els seus propis partits, on pot publicar-ne de nous, editar els que ja ha creat o esborrar-los si s'ha equivocat.
  * **Usuari Administrador:** Hi ha un tipus de compte amb permisos especials (`admin`) que té accés a un panell de control complet. Des d'aquí pot gestionar tots els partits de la web, donar o treure permisos d'administrador a altres persones, eliminar comptes d'usuari i assignar un nou autor als partits que s'hagin quedat sense creador.

---

## Què cal fer amb els articles/partits associats a un usuari esborrat?

S'ha optat per **mantenir els partits publicats deixant-los sense autor (`ON DELETE SET NULL`)** i permetre que l'administrador els pugui **reassignar a un altre usuari actiu** des del seu panell.

**Justificació de l'elecció:**
* **No perdre contingut:** Si s'esborressin els partits en cascada (`ON DELETE CASCADE`), es perdria informació i històric útil de la web cada vegada que s'elimina un compte.
* **Integritat i control:** Amb `ON DELETE SET NULL` a la clau forana `usuari_id`, la base de dades evita errors deixant el camp a `NULL` temporalment, i l'administrador pot assignar fàcilment aquests partits a un altre usuari responsable.