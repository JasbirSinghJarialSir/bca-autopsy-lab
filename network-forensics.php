<?php
/**
 * Dedicated Page: From Computer Networks to Digital Forensics
 */
$pageTitle = "From Computer Networks to Digital Forensics";
$pageDesc = "Discover how network packets and protocols relate directly to endpoint storage artifacts, browser history, and Autopsy forensic investigations.";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header Banner -->
    <div class="text-center max-w-800 mx-auto mb-5">
        <span class="badge-cyber cyan mb-2"><i class="fa-solid fa-network-wired"></i> Academic Bridge</span>
        <h1 class="fw-bold">From Computer Networks to Digital Forensics</h1>
        <p class="text-secondary fs-6">
            Bridging what BCA students learn in Computer Networks (OSI Model, IP packets, Wireshark, HTTP/DNS) with what investigators find at rest inside operating systems using Autopsy.
        </p>
    </div>

    <!-- Comparative Visual: Wireshark vs Autopsy -->
    <div class="row g-4 mb-5">
        <!-- Wireshark Card -->
        <div class="col-lg-6">
            <div class="cyber-card h-100 p-4 border-top border-4 border-info">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded bg-info-subtle text-info p-3 fs-3">
                            <i class="fa-solid fa-water"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Wireshark</h4>
                            <span class="badge bg-info">Network Forensics / Traffic Analysis</span>
                        </div>
                    </div>
                </div>
                <p class="text-secondary small mb-4">
                    Wireshark captures and inspects <strong>data in transit</strong> across physical or wireless network interfaces in real time.
                </p>
                <h6 class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.5px;">Key Investigation Focus:</h6>
                <ul class="list-group list-group-flush mb-4 small bg-transparent">
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-info me-2"></i> <strong>Live Network Packets</strong>: Ethernet frames, IP headers, TCP/UDP streams</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-info me-2"></i> <strong>Protocols in Motion</strong>: DNS lookups, HTTP requests, TLS handshakes, ARP broadcasts</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-info me-2"></i> <strong>IP Addresses &amp; Ports</strong>: Source/Destination socket pairs (e.g. `192.168.1.100:54321 &rarr; 93.184.216.34:443`)</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-info me-2"></i> <strong>Network Latency &amp; Session Duration</strong>: Packet loss, SYN/ACK timing</li>
                </ul>
                <div class="p-3 rounded bg-secondary-subtle small border">
                    <strong>Limitation</strong>: Once the connection terminates and packets leave the wire, Wireshark cannot recover files unless active full packet capture (PCAP) was pre-configured.
                </div>
            </div>
        </div>

        <!-- Autopsy Card -->
        <div class="col-lg-6">
            <div class="cyber-card h-100 p-4 border-top border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded bg-primary-subtle text-primary p-3 fs-3">
                            <i class="fa-solid fa-hard-drive"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Autopsy</h4>
                            <span class="badge bg-primary">Endpoint / Storage Forensics</span>
                        </div>
                    </div>
                </div>
                <p class="text-secondary small mb-4">
                    Autopsy inspects <strong>data at rest</strong> stored in physical sectors, file systems, and unallocated clusters of storage media.
                </p>
                <h6 class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.5px;">Key Investigation Focus:</h6>
                <ul class="list-group list-group-flush mb-4 small bg-transparent">
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-primary me-2"></i> <strong>Storage Artifacts</strong>: NTFS Master File Table (`$MFT`), file metadata, FAT directory entries</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-primary me-2"></i> <strong>Browser Artifacts</strong>: Chrome/Firefox SQLite history, cache blobs, cookies, web downloads</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-primary me-2"></i> <strong>Deleted Files &amp; Unallocated Space</strong>: Carving deleted documents and hidden malware binaries</li>
                    <li class="list-group-item bg-transparent text-secondary px-0 py-2"><i class="fa-solid fa-check text-primary me-2"></i> <strong>Cryptographic Hashes &amp; Timelines</strong>: SHA-256 integrity and chronological event sequence</li>
                </ul>
                <div class="p-3 rounded bg-secondary-subtle small border">
                    <strong>Advantage</strong>: Autopsy can discover evidence of network activities that took place months or years ago through persisted disk artifacts.
                </div>
            </div>
        </div>
    </div>

    <!-- The Correlation Equation -->
    <div class="cyber-card p-4 p-md-5 mb-5 text-center" style="background: radial-gradient(circle at center, rgba(124, 58, 237, 0.08), transparent 70%), var(--bg-card);">
        <span class="badge-cyber purple mb-3"><i class="fa-solid fa-equals"></i> The Forensic Correlation Formula</span>
        <h2 class="fw-bold mb-4 font-mono" style="font-size: clamp(1.1rem, 2.5vw, 1.8rem);">
            <span class="text-info">Network Evidence</span> + 
            <span class="text-primary">Endpoint Evidence</span> + 
            <span class="text-warning">User Activity</span> + 
            <span class="text-success">Timeline</span> <br class="d-none d-md-inline">
            <span class="text-secondary">=</span> 
            <span class="text-purple">Stronger Investigation</span>
        </h2>
        <p class="text-secondary max-w-750 mx-auto small mb-0">
            A single artifact in isolation is rarely definitive proof. When an investigator correlates a firewall packet log with an Autopsy browser history timestamp, a downloaded file hash, and an OS logon event, the investigation reaches scientific certainty.
        </p>
    </div>

    <!-- Mapping Table: Computer Network Concept to Forensic Artifact -->
    <div class="cyber-card p-4 mb-5">
        <h4 class="fw-bold mb-3"><i class="fa-solid fa-table me-2 text-primary"></i> Network Concepts to Forensic Artifacts Mapping</h4>
        <p class="text-secondary small mb-4">
            Study how common concepts from your BCA Computer Networks syllabus translate directly into physical artifacts extracted during an Autopsy investigation:
        </p>

        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th>Computer Network Concept</th>
                        <th>Network Role</th>
                        <th>Digital Forensic Storage Artifact</th>
                        <th>Where Autopsy Discovers It</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>URL / HTTP Request</strong></td>
                        <td>Web resource identifier used in HTTP GET/POST</td>
                        <td>Browser History &amp; Typed URLs</td>
                        <td><code>Results &rarr; Extracted Content &rarr; Web History</code> (SQLite DB)</td>
                    </tr>
                    <tr>
                        <td><strong>DNS Domain Name</strong></td>
                        <td>Resolves human-readable domain to IP</td>
                        <td>Cached Hostnames &amp; DNS Cache</td>
                        <td>Browser <code>History</code>, Windows DNS Resolver Cache, Hosts file</td>
                    </tr>
                    <tr>
                        <td><strong>File Download / Payload</strong></td>
                        <td>TCP file transfer stream</td>
                        <td>Download History &amp; Zone.Identifier</td>
                        <td><code>Results &rarr; Extracted Content &rarr; Web Downloads</code> &amp; MFT</td>
                    </tr>
                    <tr>
                        <td><strong>Session Cookie / Token</strong></td>
                        <td>Stateful authentication across stateless HTTP</td>
                        <td>Browser Cookies Store</td>
                        <td><code>Results &rarr; Extracted Content &rarr; Web Cookies</code></td>
                    </tr>
                    <tr>
                        <td><strong>Web Images / Stylesheets</strong></td>
                        <td>Cached HTTP assets for performance</td>
                        <td>Browser Cache Data</td>
                        <td><code>Users\Appdata\Local\Google\Chrome\Cache\</code> binary blobs</td>
                    </tr>
                    <tr>
                        <td><strong>IP Address (Source/Dest)</strong></td>
                        <td>Host identification and routing across networks</td>
                        <td>Log entries, Config files, Event Logs</td>
                        <td><code>Security.evtx</code> (Event 4624), Web server <code>access.log</code></td>
                    </tr>
                    <tr>
                        <td><strong>UTC Network Timestamp</strong></td>
                        <td>Network packet timing and NTP synchronization</td>
                        <td>MACB Timestamps &amp; Chrome Epoch</td>
                        <td><code>$MFT</code> Standard Info, WebKit microsecond timestamps</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Caution Box on Correlation -->
    <div class="pedagogy-box warning-box">
        <div class="box-header">
            <i class="fa-solid fa-triangle-exclamation"></i> Critical Forensic Principle: Observation vs Correlation
        </div>
        <p class="mb-0 small">
            Finding an IP address or domain string inside a file on a suspect's computer does <strong>NOT</strong> automatically prove that malicious communication occurred. The string might be inside a tutorial document, a cached advertisement, or a proxy log. An investigator must always cross-examine timestamps, firewall logs, and user activity before reaching a conclusion.
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
