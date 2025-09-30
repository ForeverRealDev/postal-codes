<a href="https://github.com/ForeverRealDev/postal-codes">
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://banners.beyondco.de/Postal%20Codes.png?theme=dark&packageManager=composer+require&packageName=foreverrealdev%2Fpostal-codes&pattern=circuitBoard&style=style_1&description=Comprehensive+and+clean+collection+of+global+postal+code+datasets.&md=1&showWatermark=0&fontSize=225px&images=https%3A%2F%2Flaravel.com%2Fimg%2Flogomark.min.svg" />
        <img alt="postal-codes" src="https://banners.beyondco.de/Postal%20Codes.png?theme=light&packageManager=composer+require&packageName=foreverrealdev%2Fpostal-codes&pattern=circuitBoard&style=style_1&description=Comprehensive+and+clean+collection+of+global+postal+code+datasets.&md=1&showWatermark=0&fontSize=225px&images=https%3A%2F%2Flaravel.com%2Fimg%2Flogomark.min.svg" />
    </picture>
</a>

# Laravel Zero Postal Codes Project

<p align="center">
  <a title="license" href="./LICENSE"><img src="https://img.shields.io/github/license/ForeverRealDev/postal-codes" alt="license"></a>
  <a title="laravel" href="https://laravel.com"><img src="https://img.shields.io/badge/logo-laravel-blue?logo=laravel" alt="laravel"></a>
  <a title="packagist" href="https://packagist.org/packages/ForeverRealDev/postal-codes"><img src="https://img.shields.io/packagist/v/foreverrealdev/postal-codes.svg?style=flat-square" alt="Latest Version on Packagist"></a>
  <a title="downloads" href="https://packagist.org/packages/thecoderraman/postal-codes"><img src="https://img.shields.io/packagist/dt/foreverrealdev/postal-codes.svg?style=flat-square" alt="Total Downloads on Packagist"></a>
</p>

# **🌍 Laravel Zero GeoZip Processor**

A powerful Command-Line Interface (CLI) application built with **Laravel Zero** to manage, download, extract, and process the GeoName postal code datasets for over 100 countries.

This tool orchestrates the entire data pipeline, converting raw ZIP archives into structured, usable data formats (JSON, XML, CSV) with a single command.

## **✨ Features**

* **Complete Data Pipeline:** Run the entire process—from download to cleanup—with one simple command.  
* **Multi-Country Support:** Fetches and processes postal code data for all countries available in the GeoName dataset (currently over 100).  
* **Corrupt File Handling:** Automatic validation and retry logic for corrupted or incomplete ZIP downloads.  
* **Disk Space Pre-check:** A dedicated command to verify sufficient free disk space before starting large downloads and processing tasks.  
* **Flexible Output:** Raw data is processed and exported into multiple common formats: **JSON**, **XML**, and **CSV**.  
* **Granular Control:** Individual commands allow you to run specific steps (Download, Extract, Process, Cleanup) independently.

## **🚀 Installation**

This project is a standalone Laravel Zero application.

1. **Clone the Repository:**  
   git clone [https://github.com/ForeverRealDev/postal-codes.git](https://github.com/ForeverRealDev/postal-codes.git)  
   cd postal-codes

2. **Install Dependencies:**  
   composer install

3. Run the Executable:  
   The application's executable is typically named application (or the name defined in your composer.json):  
   ./postal-codes list

   *(You may rename the executable for convenience, e.g., mv postal-codes zipdata)*

## **💡 Usage**

The primary way to use the application is through the orchestrated pipeline command.

### **Running the Full Pipeline**

This command executes all steps in sequence: Disk Check $\\rightarrow$ Download $\\rightarrow$ Extract $\\rightarrow$ Process $\\rightarrow$ Cleanup (keeping output files).

\# Run the complete data sync pipeline  
./postal-codes zipcodes:pipeline

**Customizing Directories (Optional):**

You can specify where source (temporary) files are stored and where final output files are generated.

./postal-codes zipcodes:pipeline \\  
    \--source-dir=temp/raw\_data \\  
    \--target-dir=exports

### **Individual Steps (Advanced Use)**

For debugging or managing storage, you can run each step manually.

| Command | Description |
| :---- | :---- |
| check:diskspace | Verifies free space before starting. |
| zipcodes:download | Downloads all country ZIP archives. |
| zipcodes:extract | Extracts .txt files from downloaded ZIPs. |
| zipcodes:process | Parses .txt files and creates JSON, XML, CSV outputs. |
| zipcodes:cleanup | Removes raw/temp files (.zip, .txt) and optionally, output files. |

## **⚙️ Available Commands**

Here is a full list of all available commands and their options.

### **zipcodes:pipeline**

Runs the full sequence: Check Disk $\\rightarrow$ Download $\\rightarrow$ Extract $\\rightarrow$ Process $\\rightarrow$ Cleanup (keeping output).

| Option | Default | Description |
| :---- | :---- | :---- |
| \--source-dir | storage/app/data | The directory for source/temp ZIP and TXT files. |
| \--target-dir | data | The directory where final JSON, XML, and CSV files are saved. |

### **zipcodes:download**

Downloads all GeoName ZIP archives. Includes validation and retry logic.

| Option | Default | Description |
| :---- | :---- | :---- |
| \--source-dir | storage/app/data | The directory where source zip files will be stored. |

### **zipcodes:extract**

Extracts the raw .txt files from the country ZIP archives.

| Option | Default | Description |
| :---- | :---- | :---- |
| \--source-dir | storage/app/data | The directory containing source zip files and where .txt files will be extracted. |

### **zipcodes:process**

Parses the raw .txt files and exports the structured data.

| Option | Default | Description |
| :---- | :---- | :---- |
| \--source-dir | storage/app/data | The directory where source country .txt files are stored. |
| \--target-dir | data | The directory where output files are written to. |

### **zipcodes:cleanup**

Deletes generated files to free up space.

| Option | Default | Description |
| :---- | :---- | :---- |
| \--keep-output | false | If set, the generated JSON, XML, and CSV files are kept. Only the raw ZIP and TXT files are deleted. |
| \--source-dir | storage/app/data | The directory where source files are stored. |
| \--target-dir | data | The directory where output files are located. |

### **check:diskspace**

Performs an initial disk space check before a data operation.

| Option | Default | Description |
| :---- | :---- | :---- |
| \--target-dir | data | The directory path to check for free space for output files. |
| \--source-dir | storage/app/data | The directory path to check for free space for source/temp files. |
| \--required-gb | 2 | The minimum required free space in gigabytes. |

## **🤝 Contributions**

Contributions are welcome\! Please submit a pull request or open an issue if you find a bug or have a feature suggestion.

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

Please make sure to update tests as appropriate.

## Repository Branches
- **master** -> any pull request of changes this branch
- **main** -> don´t modify, this is what is running in production

###### Pull Requests
1. Fork the repo and create your branch:
   `#[type]/PR description`
1. Ensure to describe your pull request:
   Edit the PR title by adding a semantic prefix like `Added`, `Updated:`, `Fixed:` etc.
   **Title:**
   `#[issue] PR title -> #90 Fixed styles the button`

## License

This package is open-sourced software licensed under the [MIT license](LICENSE.md).

## Authors

* [Raman Verma](https://github.com/TheCoderRaman)
* [Forever Real Dev](https://github.com/ForeverRealDev)

## Code of Conduct

In order to ensure that the Postal Codes community is welcoming to all, please review and abide by the [Code of Conduct](./CODE_OF_CONDUCT.md).

## Security Vulnerabilities

If you discover a security vulnerability within Postal Codes, please send an e-mail to Raman Verma via [e-mail](mailto:foreverrealdev@gmail.com).
All security vulnerabilities will be promptly addressed.

## Support

For support, please open an issue on the [GitHub repository](https://github.com/ForeverRealDev/postal-codes).

*Built with love using **Laravel Zero**.*