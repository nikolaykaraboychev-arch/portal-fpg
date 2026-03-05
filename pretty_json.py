#!/usr/bin/env python3
"""
Pretty-print JSON with colorized output using ANSI escape codes.
Usage: python pretty_json.py <file.json>
"""

import json
import sys
from typing import Any

# ANSI color codes
COLORS = {
    "reset": "\033[0m",
    "key": "\033[94m",      # Blue
    "string": "\033[92m",   # Green
    "number": "\033[93m", # Yellow
    "boolean": "\033[91m", # Red
    "null": "\033[90m",   # Gray
    "brace": "\033[97m",  # White
}


def colorize_json(obj: Any, indent: int = 0) -> str:
    """Recursively colorize JSON object."""
    spaces = "  " * indent
    
    if obj is None:
        return f"{COLORS['null']}null{COLORS['reset']}"
    
    if isinstance(obj, bool):
        return f"{COLORS['boolean']}{str(obj).lower()}{COLORS['reset']}"
    
    if isinstance(obj, (int, float)):
        return f"{COLORS['number']}{obj}{COLORS['reset']}"
    
    if isinstance(obj, str):
        return f'{COLORS["string"]}"{obj}"{COLORS["reset"]}'
    
    if isinstance(obj, list):
        if not obj:
            return f"{COLORS['brace']}[]{COLORS['reset']}"
        items = [f"\n{spaces}  {colorize_json(item, indent + 1)}" for item in obj]
        return f"{COLORS['brace']}[{COLORS['reset']}{','.join(items)}\n{spaces}{COLORS['brace']}]{COLORS['reset']}"
    
    if isinstance(obj, dict):
        if not obj:
            return f"{COLORS['brace']}{{}}{COLORS['reset']}"
        items = []
        for key, value in obj.items():
            colored_key = f"{COLORS['key']}\"{key}\"{COLORS['reset']}"
            colored_value = colorize_json(value, indent + 1)
            items.append(f"\n{spaces}  {colored_key}: {colored_value}")
        return f"{COLORS['brace']}{{{COLORS['reset']}{','.join(items)}\n{spaces}{COLORS['brace']}}}{COLORS['reset']}"
    
    return str(obj)


def main():
    if len(sys.argv) < 2:
        print(f"Usage: {sys.argv[0]} <file.json>", file=sys.stderr)
        sys.exit(1)
    
    filepath = sys.argv[1]
    
    try:
        with open(filepath, 'r') as f:
            data = json.load(f)
    except FileNotFoundError:
        print(f"Error: File '{filepath}' not found", file=sys.stderr)
        sys.exit(1)
    except json.JSONDecodeError as e:
        print(f"Error: Invalid JSON - {e}", file=sys.stderr)
        sys.exit(1)
    
    print(colorize_json(data))


if __name__ == "__main__":
    main()
