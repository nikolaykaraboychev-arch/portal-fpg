#!/usr/bin/env python3
"""
Structured code review checklist runner.
Usage: python review.py <file_path>
"""

import sys
import ast
from pathlib import Path


def check_python_file(filepath: Path) -> list[str]:
    """Run Python-specific checks."""
    issues = []
    content = filepath.read_text()
    
    # Check for type hints
    if 'def ' in content and '->' not in content:
        issues.append("Consider adding return type hints to functions")
    
    # Check for docstrings
    try:
        tree = ast.parse(content)
        for node in ast.walk(tree):
            if isinstance(node, ast.FunctionDef):
                if not ast.get_docstring(node):
                    issues.append(f"Function '{node.name}' missing docstring")
    except SyntaxError:
        issues.append("File has syntax errors")
    
    return issues


def main():
    if len(sys.argv) < 2:
        print("Usage: python review.py <file_path>")
        sys.exit(1)
    
    filepath = Path(sys.argv[1])
    if not filepath.exists():
        print(f"File not found: {filepath}")
        sys.exit(1)
    
    print(f"Reviewing: {filepath}")
    print("=" * 50)
    
    # Language-specific checks
    if filepath.suffix == '.py':
        issues = check_python_file(filepath)
    else:
        issues = ["No automated checks for this file type yet"]
    
    # General checks
    content = filepath.read_text()
    if 'TODO' in content or 'FIXME' in content:
        issues.append("Contains TODO/FIXME comments")
    if 'print(' in content and 'logging' not in content:
        issues.append("Uses print() instead of logging")
    
    # Output
    if issues:
        print("Issues found:")
        for issue in issues:
            print(f"  - {issue}")
    else:
        print("No obvious issues found (automated checks only)")
    
    print("\nManual review checklist:")
    print("  [ ] Correctness - handles all cases")
    print("  [ ] Performance - no obvious bottlenecks")
    print("  [ ] Security - input validated, no injection")
    print("  [ ] Maintainability - clear names, focused functions")
    print("  [ ] Testing - adequate coverage")


if __name__ == "__main__":
    main()
