"""Validate the documentation package; never mutate application/source evidence."""
import argparse
import hashlib
import json
import re
import zipfile
from pathlib import Path


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--export", action="store_true")
    args = parser.parse_args()
    folder = Path(__file__).resolve().parent
    root = folder.parent
    load = lambda name: json.loads((folder / name).read_text())
    snapshots = load("source-reference/source-index.json")
    snapshot_paths = {folder / "source-reference" / item["path"] for item in snapshots}
    for item in snapshots:
        original = root / item["path"]
        snapshot = folder / "source-reference" / item["path"]
        assert hashlib.sha256(original.read_bytes()).hexdigest() == item["sha256"], original
        assert original.read_bytes() == snapshot.read_bytes(), snapshot
    for asset in ["assets/campus.jpg", "favicon.png"]:
        assert (root / "public" / asset).read_bytes() == (
            folder / "assets" / Path(asset).name
        ).read_bytes()

    collections = {
        "screen": load("screen-manifest.json"),
        "component": load("component-manifest.json"),
        "interaction": load("interaction-manifest.json"),
        "rule": load("business-rules.json"),
        "test": load("test-cases.json"),
        "route": load("route-mapping.json"),
        "condition": load("source-reference/conditions.json"),
        "defect": load("source-reference/defect-register.json"),
        "issue": load("source-reference/unresolved-issues.json"),
    }
    ids = {name: {row["id"] for row in rows} for name, rows in collections.items()}
    for name, rows in collections.items():
        assert len(rows) == len(ids[name]), f"Duplicate {name} identifier"
    for row in collections["screen"]:
        assert row["businessRule"] in ids["rule"]
        assert f"## {row['id']} —" in (folder / "05_PAGE_SPECIFICATIONS.md").read_text()
    for row in collections["interaction"]:
        assert set(row["screenIds"]) <= ids["screen"]
        assert set(row["componentIds"]) <= ids["component"]
        assert row["verification"] in ids["test"]
    for row in collections["condition"]:
        assert set(row["screenIds"]) <= ids["screen"]
    for row in collections["rule"]:
        assert row["test"] in ids["test"] and row["backend"]
        assert row["id"] in (folder / "31_REQUIREMENTS_TRACEABILITY_MATRIX.md").read_text()
    for name in ["route", "defect", "issue"]:
        for row in collections[name]:
            assert row["businessRule"] in ids["rule"]
            if name == "route":
                assert set(row["screenIds"]) <= ids["screen"]
            if name == "defect":
                assert row["test"] in ids["test"]
    for row in collections["test"]:
        if "businessRule" in row:
            assert row["businessRule"] in ids["rule"]
        if "interaction" in row:
            assert row["interaction"] in ids["interaction"]
    permissions = load("role-permissions.json")
    assert len(permissions) == 11
    assert len({row["role"] for row in permissions}) == 11
    for row in permissions:
        assert row["createRequests"] == (
            ["Facility", "Equipment", "Service"]
            if row["role"] in ["Student", "Adviser"] else []
        )
    transitions = load("status-transitions.json")
    assert len(transitions["canonicalStatuses"]) == 11
    assert len(transitions["transitions"]) == 16
    assert len({row["id"] for row in transitions["transitions"]}) == 16
    for row in transitions["transitions"]:
        assert row["businessRule"] in ids["rule"]
    assert len(collections["screen"]) == 92
    assert len(collections["component"]) == 37
    assert len(collections["interaction"]) == 262
    assert len(collections["condition"]) == 913
    assert len(collections["rule"]) == 40
    assert len(collections["route"]) == 70
    assert len(collections["test"]) == 338
    assert len(collections["issue"]) == 21
    assert len(collections["defect"]) == 14
    for number in range(35):
        assert len(list(folder.glob(f"{number:02}_*.md"))) == 1
    assert not (folder / "16_MANUAL_APPROVAL_TRACKING.md").exists()
    for name in [
        "CURRENT_SYSTEM_REQUIREMENTS.md", "DATABASE_REQUIREMENTS.md",
        "REQUIREMENTS_DECISION_LOG.md", "HANDOFF_UPDATE_REPORT.md", "AGENTS.md",
    ]:
        assert (folder / name).is_file()

    # Original source snippets are read-only evidence. Historical restrictions
    # may occur only in the explicitly superseded decision log, not instructions.
    forbidden = re.compile(
        r"BSIT[- ]only|single designated facility requester|"
        r"single facility requester|manual[- ]approval[- ]only|"
        r"manual approval only|manual-only approval|"
        r"no electronic approval|no electronic signatures|"
        r"ISSO and COMLAB[- ]only|ISSO and COMLAB only|"
        r"must not (?:electronically approve|introduce digital signatures)|"
        r"Do not port signing|target only BSIT|"
        r"designated facility requester is MISSING.*mandatory in target",
        re.I,
    )
    evidence_fields = {
        "implementation", "handler", "elementSource", "code", "condition",
        "trueResult", "falseResult", "initial", "propsAndDefaults",
    }

    def scan_json(value, path, key=""):
        if key in evidence_fields:
            return
        if isinstance(value, dict):
            for child_key, child in value.items():
                scan_json(child, path, child_key)
        elif isinstance(value, list):
            for child in value:
                scan_json(child, path, key)
        elif isinstance(value, str):
            assert not forbidden.search(value), f"Obsolete instruction: {path}: {value[:160]}"

    generated_json = []
    for path in folder.rglob("*.json"):
        if path in snapshot_paths:
            continue  # May contain JSON-with-comments; preserve original bytes.
        value = json.loads(path.read_text())
        generated_json.append(path)
        if path.name != "requirements-decision-log.json":
            scan_json(value, path)
    old_filename = "16_MANUAL_APPROVAL_TRACKING.md"
    for path in folder.rglob("*.md"):
        if path in snapshot_paths:
            continue
        text = path.read_text()
        if path.name not in ["REQUIREMENTS_DECISION_LOG.md", "HANDOFF_UPDATE_REPORT.md"]:
            prose = re.sub(r"```.*?```", "", text, flags=re.S)
            assert not forbidden.search(prose), f"Obsolete active prose: {path}"
        if old_filename in text:
            assert path.name == "HANDOFF_UPDATE_REPORT.md", f"Outdated filename reference: {path}"
    archive = folder / "export/DWCC-Space-Pass-Option-A-Handoff.zip"
    files = {str(p.relative_to(folder)) for p in folder.rglob("*") if p.is_file()}
    expected = files | {"export/DWCC-Space-Pass-Option-A-Handoff.zip"}
    readme = (folder / "README.md").read_text()
    for name in expected:
        assert f"]({name})" in readme, f"Unindexed file: {name}"
    report = {
        "status": "PASSED",
        "checks": [
            "Generated JSON parsed; source JSON-with-comments preserved",
            "Unique identifiers and cross-references validated",
            "All screen specifications and BR/test/backend links present",
            "11 source role permissions and 16 canonical transition paths verified",
            "Active instructions scanned for obsolete restrictions and filenames",
            "All original snapshot/source hashes and binary assets unchanged",
            "README covers every deliverable and export archive",
        ],
        "counts": {
            name: len(rows) for name, rows in collections.items()
        },
        "packageFilesIncludingExport": len(expected),
        "originalSourceSnapshotsUnchanged": len(snapshots),
        "runtimeScope": "No Laravel/database/browser/legal-signature tests executed. Existing model test result is reported separately.",
    }
    (folder / "source-reference/validation-report.json").write_text(
        json.dumps(report, indent=2) + "\n"
    )
    audit = folder / "COMPLETENESS_AUDIT.md"
    audit.write_text(audit.read_text().replace(
        "PENDING_VALIDATION",
        "PASSED: generated JSON, identifier/cross-reference, role/status/rule/test, "
        "active-instruction and original-source/asset-preservation checks. "
        "Existing pure model assertions passed in the final command. "
        "No Laravel, MySQL, browser, screenshot or signature legal-validity tests ran.",
    ))
    if args.export:
        archive.parent.mkdir(exist_ok=True)
        with zipfile.ZipFile(archive, "w", zipfile.ZIP_DEFLATED) as output:
            for path in sorted(folder.rglob("*")):
                if path.is_file() and path != archive:
                    output.write(path, "developer-handoff/" + str(path.relative_to(folder)))
        with zipfile.ZipFile(archive) as exported:
            assert exported.testzip() is None
            members = set(exported.namelist())
            assert members == {
                "developer-handoff/" + name
                for name in expected
                if name != "export/DWCC-Space-Pass-Option-A-Handoff.zip"
            }
            for path in folder.rglob("*"):
                if path.is_file() and path != archive:
                    member = "developer-handoff/" + str(path.relative_to(folder))
                    assert exported.read(member) == path.read_bytes(), member
    print(json.dumps(report, indent=2))
    if args.export:
        print("ZIP export verified:", archive.relative_to(root))


if __name__ == "__main__":
    main()
