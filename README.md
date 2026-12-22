
Mit diesem Modul kann man eine Gastkundenaccount auf ein reguläres Kundenkonto umstellen
Folgende Funktionen bietet das Modul MITS_ChangeGuestToCustomer:

- Gastkundenkonto auf Knopfdruck zu einem Kundenkonto umwandeln
- Gastkundenkonto auf Knopfdruck zu einem Kundenkonto umwandeln und das generierte Password direkt dem Kunden zusenden

<hr />

# MITS_ChangeGuestToCustomer für modified eCommerce Shopsoftware
(c) Copyright by Hetfield - MerZ IT-SerVice

- Author: 	Hetfield - https://www.merz-it-service.de
- Version: 	modified eCommerce Shopsoftware ab der Version 2.0.0.0 rev 9678
- Modulversion: 1.0.1 (POST-/CSRF-Sicherheitsupdate; zuvor ohne Modulversionskennung)

<hr />

## Lizenzinformationen:

Diese Erweiterung ist unter der GNU/GPL lizensiert. Eine Kopie der Lizenz liegt diesem Modul bei 
oder kann unter der URL http://www.gnu.org/licenses/gpl-2.0.txt heruntergeladen werden. Die 
Copyrighthinweise müssen erhalten bleiben, bzw. mit eingebaut werden. Zuwiderhandlungen verstoßen 
gegen das Urheberrecht und die GPL und werden zivil- und strafrechtlich verfolgt!

<hr />

## Anleitung für das Modul MITS_ChangeGuestToCustomer © by Hetfield (MerZ IT-SerVice)

### Installation

Systemvoraussetzung: Funktionsfähige modified eCommerce Shopsoftware ab der Version 2.0.0.0 rev 9678

Vor der Installation des Moduls sichern sie bitte komplett ihre aktuelle Shopinstallation (Dateien und Datenbank)!
Für eventuelle Schäden übernehmen wir keine Haftung!
Die Installation und Nutzung des Moduls ***MITS_ChangeGuestToCustomer*** erfolgt auf eigene Gefahr!

Die Installation des Moduls ***MITS_ChangeGuestToCustomer*** ist in der aktuellen Shopversion ab 2.x ziemlich einfach.

    1. Falls der admin-Order des Shops unbenannt wurde, dann entsprechnd auch den Ordner admin 
       im Verzeichns shoproot des Moduls vor dem Hochladen ebenfalls entsprechend umbenennen!

    2. Kopieren Sie anschließend einfach alle Dateien in dem Verzeichnis shoproot aus dem Modulpaket 
       MITS_ChangeGuestToCustomer in das Hauptverzeichnis ihrer bestehenden 
       modified eCommerce Shopsoftware 2.x Installation. Es werden dabei keine Dateien überschrieben!

    3. FERTIG!

--------------------------------------------------------------------------------------------------------
Wir hoffen, das Modul ***MITS_ChangeGuestToCustomer*** für die modified eCommerce Shopsoftware 2.x gefällt ihnen!
Benötigen sie Unterstützung bei der individuellen Anpassung des Moduls oder haben sie eventuell doch Probleme beim Einbau?
Gerne können sie unseren kostenpflichtigen Support in Anspruch nehmen.
Kontaktieren sie uns einfach unter <a href="https://www.merz-it-service.de/Kontakt.html">info(at)merz-it-service.de</a>

<hr />
<img src="https://www.merz-it-service.de/images/logo.png" alt="MerZ IT-SerVice" title="MerZ IT-SerVice" />
MerZ IT-SerVice
Nicole Grewe - Am Berndebach 35a - D-57439 Attendorn
Telefon: 0 27 22 - 63 13 63 - Telefax: 0 27 22 - 63 14 00
E-Mail: <a href="https://www.merz-it-service.de/Kontakt.html">Info(at)MerZ-IT-SerVice.de</a> - Internet: <a href="https://www.merz-it-service.de">www.MerZ-IT-SerVice.de</a>

<hr />

### 1.0.2 (07.12.2026)

- Verarbeitung im eigenen External-Verzeichnis; Admin-Hook ist nur noch der Einstieg.
- Serverseitige Kundenberechtigung, aktueller Adminstatus, POST sowie eigener und nativer CSRF-Token geprueft.
- Administratoren und bereits konvertierte Konten werden nicht veraendert; E-Mail erst nach bestaetigter Kontoaenderung.
- Installation durch vollstaendiges Ueberspielen der Dateien. Kein Systemmodul und keine Datenbankmigration erforderlich.


### 1.0.3 – Hauptadministratorrechte

Der authentifizierte Hauptadministrator (Kunden-ID 1) behält alle Modulrechte. Bestehende Rechte anderer Administratoren sowie die regulären Sicherheitsprüfungen bleiben erhalten.
