STUDENT NAME: RAHEEM NORTEI ADOM
STUDENT ID: 22445246
QUESTION NUMBER: 4

**Why is export() final while formatHeader() and formatRow() are abstract?**

The `export()` method is declared `final` because it defines the overall procedure for generating a report. It ensures that every report follows the same sequence of generating the header, formatting the rows and producing the footer.

Declaring it final prevents subclasses from overriding the method and changing the overall report-generation procedure.

The `formatHeader()` and `formatRow()` methods are abstract because different report formats require different formatting rules. For example, CSV reports use comma-separated values, while Markdown reports use Markdown table formatting.

Therefore, each concrete exporter must provide its own implementation of these abstract methods.

**Compare the roles of the interface, abstract class and trait.**

**Interface – Exportable**

The `Exportable` interface defines a contract that implementing classes must follow. It specifies the `export()` and `getFileExtension()` methods that implementing classes must provide.

**Abstract Class – ReportExporter**

The `ReportExporter` abstract class provides a common structure and shared functionality for report exporters. It contains the title, date, timestamp functionality and the general report-exporting procedure. It also declares abstract methods that subclasses must implement.

**Trait – Timestampable**

The `Timestampable` trait provides reusable timestamp functionality through the `stamp()` method. It allows the `ReportExporter` class to use this functionality without requiring inheritance from another class.

Together, the interface, abstract class and trait promote code reusability, consistency and maintainability.