# BCA Digital Forensics Lab — Training Evidence Data Guide

## 1. Safety & Legal Compliance Notice
This directory contains **synthetic, safe, non-confidential training datasets** designed specifically for university lab exercises in Digital Forensics and Autopsy analysis.

* **Never commit large raw disk images** (`.raw`, `.dd`, `.e01`, `.vmdk`) to GitHub. Large images are excluded via `.gitignore`.
* **Never distribute real-world private user data, live malware, or non-anonymized databases.**

---

## 2. Authorized Synthetic Training Images
For hands-on practicals (Practicals 3 through 10), faculty can place the authorized synthetic raw image in this directory:

* **File Name**: `lab_evidence_01.raw` (or `.dd` / `.e01`)
* **Expected Size**: ~500 MB to 2 GB
* **Synthetic Scenario**: "The Suspicious Download" (Simulated endpoint activity on 15-August-2026).

### Adding a New Forensic Disk Image:
1. Copy your `.raw` / `.dd` forensic image into this folder `training-data/`.
2. In Autopsy, click **Add Data Source** &rarr; Select **Disk Image or VM File** &rarr; Browse to `C:\xampp\htdocs\bca-autopsy-lab\training-data\lab_evidence_01.raw`.
3. Set Timezone to **UTC**.
4. Run standard Ingest Modules (**Recent Activity**, **File Type Identification**, **Extension Mismatch Detector**, **Keyword Search**).

---

## 3. Included Synthetic Text Artifacts
For initial text searches, keyword regex testing, and log file analysis, use `sample_evidence_log.txt`.
